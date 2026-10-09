<?php

namespace App\Livewire;

use App\Models\ActivityLog;
use App\Models\Show;
use App\Services\AudioProcessorService;
use Livewire\Component;
use Livewire\WithFileUploads;

class ChoreographyEditor extends Component
{
    use WithFileUploads;

    public $name = '';

    public $description = '';

    public $audioFile;

    public $thumbnail;

    public $duration = 0;

    public $keyframes = [];

    public $currentTime = 0;

    public $selectedType = 'led';

    public $ledRed = 255;

    public $ledGreen = 0;

    public $ledBlue = 0;

    public $pumpId = 1;

    public $pumpSpeed = 50;

    public $audioUploaded = false;

    public $audioPreviewPath = null;

    // New property for effect keyframes
    public $effectMapping = [
        1 => 'Rainbow',
        2 => 'Strobe',
        3 => 'Fade',
        4 => 'Chase',
        5 => 'Blink',
        6 => 'Wave',
        7 => 'Fire',
        8 => 'Ocean',
        9 => 'Police',
    ];

    // Auto-process when audio file is uploaded
    public function updatedAudioFile()
    {
        if ($this->audioFile) {
            $this->processAudio();
        }
    }

    public function addKeyframe()
    {
        $data = [];

        if ($this->selectedType === 'led') {
            $data = [
                'red' => $this->ledRed,
                'green' => $this->ledGreen,
                'blue' => $this->ledBlue,
            ];
        } else {
            $data = [
                'pump_id' => $this->pumpId,
                'speed' => $this->pumpSpeed,
            ];
        }

        $this->keyframes[] = [
            'timestamp' => $this->currentTime,
            'type' => $this->selectedType,
            'data' => $data,
        ];

        usort($this->keyframes, fn ($a, $b) => $a['timestamp'] <=> $b['timestamp']);
    }

    // New method for adding effect keyframes via drag & drop
    public function addEffectKeyframe($effectId, $effectName, $timestamp, $speed = 50, $brightness = 100)
    {
        // Ensure timestamp is numeric
        $timestamp = is_numeric($timestamp) ? (float) $timestamp : 0;
        
        $this->keyframes[] = [
            'timestamp' => (int) $timestamp,
            'type' => 'effect',
            'data' => [
                'effect_id' => (int) $effectId,
                'effect_name' => $effectName,
                'speed' => (int) $speed,
                'brightness' => (int) $brightness,
            ],
        ];

        usort($this->keyframes, fn ($a, $b) => $a['timestamp'] <=> $b['timestamp']);

        // Safe conversion for gmdate
        $timestampSeconds = (int) floor($timestamp / 1000);
        $timeFormatted = gmdate('i:s', $timestampSeconds);
        session()->flash('message', "Effect '{$effectName}' ditambahkan di waktu {$timeFormatted} (Speed: {$speed}%, Brightness: {$brightness}%)");
    }

    public function removeKeyframe($index)
    {
        unset($this->keyframes[$index]);
        $this->keyframes = array_values($this->keyframes);
    }

    public function saveShow()
    {
        // Auto-generate name if empty
        if (empty($this->name)) {
            $this->name = 'Show '.now()->format('Y-m-d H:i');
        }

        $this->validate([
            'duration' => 'required|integer|min:0',
            'thumbnail' => 'nullable|image|max:2048',
        ]);

        $audioPath = null;
        if ($this->audioFile) {
            // Save directly to public folder (not storage) for easy access
            $extension = $this->audioFile->getClientOriginalExtension();
            $filename = time().'_'.uniqid().'.'.$extension;

            try {
                // Copy file to public folder using Livewire's storeAs method first
                $tempPath = $this->audioFile->storeAs('temp', $filename, 'public');

                // Then copy from storage to public
                $sourcePath = storage_path('app/public/'.$tempPath);
                $destPath = public_path($filename);

                if (file_exists($sourcePath)) {
                    copy($sourcePath, $destPath);
                    // Delete temp file
                    \Storage::disk('public')->delete($tempPath);
                }

                // Store just the filename (not path)
                $audioPath = $filename;
            } catch (\Exception $e) {
                \Log::error('Audio file save error: '.$e->getMessage());
                session()->flash('error', 'Failed to save audio file');

                return;
            }
        }

        $thumbnailPath = null;
        if ($this->thumbnail) {
            try {
                $thumbnailPath = $this->thumbnail->store('thumbnails', 'public');
            } catch (\Exception $e) {
                \Log::error('Thumbnail save error: '.$e->getMessage());
            }
        }

        $show = Show::create([
            'name' => $this->name,
            'description' => $this->description,
            'audio_file' => $audioPath,
            'thumbnail' => $thumbnailPath,
            'duration' => $this->duration,
        ]);

        foreach ($this->keyframes as $keyframe) {
            $show->keyframes()->create($keyframe);
        }

        ActivityLog::create([
            'action' => 'Create Show',
            'description' => "Created new show: {$this->name}",
            'ip_address' => request()->ip(),
        ]);

        // Clean up temp file
        if ($this->audioPreviewPath) {
            \Storage::disk('public')->delete($this->audioPreviewPath);
        }

        session()->flash('message', 'Show created successfully!');

        return redirect('/show-manager');
    }

    public function processAudio()
    {
        if (! $this->audioFile) {
            return;
        }

        try {
            // Set time limit untuk file besar
            set_time_limit(600); // 10 minutes
            ini_set('memory_limit', '1024M'); // 1GB memory
            
            $audioProcessor = app(AudioProcessorService::class);
            $result = $audioProcessor->processAudio($this->audioFile->getRealPath());

            $this->duration = $result['duration'];
            $this->audioUploaded = true;

            // Store temporary file for preview
            $this->audioPreviewPath = $this->audioFile->store('temp', 'public');

            // Auto-generate default name if empty
            if (empty($this->name)) {
                $filename = $this->audioFile->getClientOriginalName();
                $this->name = pathinfo($filename, PATHINFO_FILENAME);
            }
            
            // Dispatch success event
            $this->dispatch('success', message: 'Audio uploaded successfully!');
        } catch (\Exception $e) {
            \Log::error('Audio upload error: ' . $e->getMessage());
            $this->dispatch('error', message: 'Failed to process audio: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.choreography-editor');
    }
}

<?php

namespace App\Livewire;

use App\Models\ActivityLog;
use App\Models\SavedLightEffect;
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
    
    public $noAudio = false; // NEW: Flag untuk show tanpa musik
    
    public $decoderId = null; // NEW: Decoder ID dari URL parameter

    public $currentTime = 0;
    
    public $endTime = 0; // NEW: End time untuk pump duration

    public $selectedType = 'led';

    public $ledRed = 255;

    public $ledGreen = 0;

    public $ledBlue = 0;

    public $pumpId = 1;

    public $pumpSpeed = 50;

    public $pumpDecoder = 1;

    public $effectId = 1;

    public $effectSpeed = 50;

    public $effectBrightness = 100;
    
    public $effectDecoder = 1; // NEW
    
    public $effectChannel = 1; // NEW
    
    public $effectEndTime = 0; // NEW: End time untuk effect duration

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
        $decoderId = null;
        $channelId = null;

        if ($this->selectedType === 'led') {
            $data = [
                'red' => $this->ledRed,
                'green' => $this->ledGreen,
                'blue' => $this->ledBlue,
            ];
        } elseif ($this->selectedType === 'pump') {
            $decoderId = $this->pumpDecoder;
            $channelId = $this->pumpId;
            
            // Calculate DMX address untuk PUMP (1 channel)
            $pumpDmxAddress = (($decoderId - 1) * 30) + $channelId;
            
            // VALIDASI: Cek DMX conflict dengan LAMPU
            foreach ($this->keyframes as $kf) {
                if ($kf['type'] === 'effect' 
                    && isset($kf['decoder_id']) && isset($kf['channel_id'])) {
                    
                    // LAMPU ambil 3 DMX channels (RGB)
                    $lampDmxStart = (($kf['decoder_id'] - 1) * 30) + (($kf['channel_id'] - 1) * 3) + 1;
                    $lampDmxEnd = $lampDmxStart + 2; // +2 karena RGB = 3 channel
                    
                    // Cek apakah PUMP DMX address ada di range LAMPU
                    if ($pumpDmxAddress >= $lampDmxStart && $pumpDmxAddress <= $lampDmxEnd) {
                        $errorMsg = "❌ CONFLICT! Pompa Decoder {$decoderId} Channel {$channelId} (DMX {$pumpDmxAddress}) BENTROK dengan LAMPU Decoder {$kf['decoder_id']} Channel {$kf['channel_id']} (DMX {$lampDmxStart}-{$lampDmxEnd})! Gunakan channel yang berbeda.";
                        session()->flash('error', $errorMsg);
                        $this->dispatch('show-error', message: $errorMsg);
                        return;
                    }
                }
            }
            
            // VALIDASI: Cek timestamp conflict dengan POMPA lain di channel yang sama
            foreach ($this->keyframes as $kf) {
                if ($kf['type'] === 'pump' 
                    && isset($kf['decoder_id']) && isset($kf['channel_id'])
                    && $kf['decoder_id'] == $decoderId 
                    && $kf['channel_id'] == $channelId
                    && ($kf['timestamp'] == $this->currentTime || $kf['timestamp'] == $this->endTime)) {
                    
                    $timeFormatted = gmdate('i:s', floor($kf['timestamp'] / 1000));
                    $errorMsg = "❌ CONFLICT! Pompa Decoder {$decoderId} Channel {$channelId} sudah ada di timestamp {$timeFormatted}. Gunakan timestamp yang berbeda!";
                    session()->flash('error', $errorMsg);
                    $this->dispatch('show-error', message: $errorMsg);
                    return;
                }
            }
            
            // VALIDASI: Cek TIME RANGE OVERLAP untuk pompa dengan duration (start-end)
            if ($this->endTime > $this->currentTime) {
                foreach ($this->keyframes as $kf) {
                    if ($kf['type'] === 'pump' 
                        && isset($kf['decoder_id']) && isset($kf['channel_id'])
                        && $kf['decoder_id'] == $decoderId 
                        && $kf['channel_id'] == $channelId) {
                        
                        // Cari END time dari keyframe ini (cari pump dengan speed=0 yang matching)
                        $existingStart = $kf['timestamp'];
                        $existingEnd = null;
                        
                        foreach ($this->keyframes as $endKf) {
                            if ($endKf['type'] === 'pump'
                                && isset($endKf['decoder_id']) && isset($endKf['channel_id'])
                                && $endKf['decoder_id'] == $decoderId
                                && $endKf['channel_id'] == $channelId
                                && $endKf['timestamp'] > $existingStart
                                && isset($endKf['data']['speed']) && $endKf['data']['speed'] == 0) {
                                $existingEnd = $endKf['timestamp'];
                                break;
                            }
                        }
                        
                        // Jika tidak ada END, berarti pompa nyala sampai akhir show
                        if (!$existingEnd) {
                            $existingEnd = $this->duration * 1000;
                        }
                        
                        // Check overlap: (newStart < existingEnd) AND (newEnd > existingStart)
                        if ($this->currentTime < $existingEnd && $this->endTime > $existingStart) {
                            $existingStartSec = floor($existingStart / 1000);
                            $existingEndSec = floor($existingEnd / 1000);
                            $newStartSec = floor($this->currentTime / 1000);
                            $newEndSec = floor($this->endTime / 1000);
                            
                            $errorMsg = "❌ TIME CONFLICT! Pompa Decoder {$decoderId} Channel {$channelId} ({$newStartSec}s-{$newEndSec}s) OVERLAP dengan pompa yang sudah ada ({$existingStartSec}s-{$existingEndSec}s)! Gunakan waktu di luar range {$existingStartSec}-{$existingEndSec}.";
                            session()->flash('error', $errorMsg);
                            $this->dispatch('show-error', message: $errorMsg);
                            return;
                        }
                    }
                }
            }
            
            // NEW: Bikin 2 keyframes (START + END)
            $dataStart = [
                'pump_id' => $this->pumpId,
                'speed' => $this->pumpSpeed,
            ];
            
            $dataEnd = [
                'pump_id' => $this->pumpId,
                'speed' => 0, // OFF
            ];
            
            // Keyframe START (pompa nyala)
            $keyframeStart = [
                'timestamp' => $this->currentTime,
                'type' => 'pump',
                'data' => $dataStart,
                'decoder_id' => $decoderId,
                'channel_id' => $channelId,
            ];
            
            $this->keyframes[] = $keyframeStart;
            
            // Keyframe END (pompa mati) - hanya jika endTime > currentTime
            if ($this->endTime > $this->currentTime) {
                $keyframeEnd = [
                    'timestamp' => $this->endTime,
                    'type' => 'pump',
                    'data' => $dataEnd,
                    'decoder_id' => $decoderId,
                    'channel_id' => $channelId,
                ];
                
                $this->keyframes[] = $keyframeEnd;
            }
            
            usort($this->keyframes, fn ($a, $b) => $a['timestamp'] <=> $b['timestamp']);
            
            $startSec = floor($this->currentTime / 1000);
            $endSec = floor($this->endTime / 1000);
            session()->flash('message', "✅ Pompa ditambahkan! Nyala di detik {$startSec}s, mati di detik {$endSec}s");
            return; // Early return untuk pump
        } elseif ($this->selectedType === 'effect') {
            $decoderId = $this->effectDecoder;
            $channelId = $this->effectChannel;
            
            $data = [
                'effect_id' => $this->effectId,
                'speed' => $this->effectSpeed,
                'brightness' => $this->effectBrightness,
            ];
            
            // NEW: Effect duration - bikin 2 keyframes (START + END)
            if ($this->effectEndTime > $this->currentTime) {
                // START keyframe
                $keyframeStart = [
                    'timestamp' => $this->currentTime,
                    'type' => 'effect',
                    'data' => $data,
                    'decoder_id' => $decoderId,
                    'channel_id' => $channelId,
                ];
                
                $this->keyframes[] = $keyframeStart;
                
                // END keyframe (turn off channel)
                $keyframeEnd = [
                    'timestamp' => $this->effectEndTime,
                    'type' => 'effect_off',  // Special type untuk matikan channel
                    'data' => [],
                    'decoder_id' => $decoderId,
                    'channel_id' => $channelId,
                ];
                
                $this->keyframes[] = $keyframeEnd;
                
                usort($this->keyframes, fn ($a, $b) => $a['timestamp'] <=> $b['timestamp']);
                
                $startSec = floor($this->currentTime / 1000);
                $endSec = floor($this->effectEndTime / 1000);
                session()->flash('message', "✅ Effect ditambahkan! Nyala di detik {$startSec}s, mati di detik {$endSec}s");
                return; // Early return
            }
        }

        $keyframe = [
            'timestamp' => $this->currentTime,
            'type' => $this->selectedType,
            'data' => $data,
        ];
        
        // Tambahkan decoder & channel untuk pump dan effect
        if ($decoderId && $channelId) {
            $keyframe['decoder_id'] = $decoderId;
            $keyframe['channel_id'] = $channelId;
        }
        
        $this->keyframes[] = $keyframe;

        usort($this->keyframes, fn ($a, $b) => $a['timestamp'] <=> $b['timestamp']);
        
        session()->flash('message', '✅ Keyframe added successfully!');
    }
    
    public function removeKeyframe($index)
    {
        unset($this->keyframes[$index]);
        $this->keyframes = array_values($this->keyframes);
    }
    public function addEffectKeyframe($effectId, $effectName, $timestamp, $speed = 50, $brightness = 100, $decoder = 1, $channel = 1)
    {
        // Ensure timestamp is numeric
        $timestamp = is_numeric($timestamp) ? (float) $timestamp : 0;
        
        // Calculate DMX address untuk LAMPU (3 channels RGB)
        $lampDmxStart = (($decoder - 1) * 30) + (($channel - 1) * 3) + 1;
        $lampDmxEnd = $lampDmxStart + 2; // +2 karena RGB = 3 channel
        
        // VALIDASI: Cek DMX conflict dengan POMPA
        foreach ($this->keyframes as $kf) {
            if ($kf['type'] === 'pump' 
                && isset($kf['decoder_id']) && isset($kf['channel_id'])) {
                
                // POMPA ambil 1 DMX channel
                $pumpDmx = (($kf['decoder_id'] - 1) * 30) + $kf['channel_id'];
                
                // Cek apakah POMPA DMX address ada di range LAMPU
                if ($pumpDmx >= $lampDmxStart && $pumpDmx <= $lampDmxEnd) {
                    $timestampSeconds = (int) floor($timestamp / 1000);
                    $timeFormatted = gmdate('i:s', $timestampSeconds);
                    $errorMsg = "❌ CONFLICT! Lampu Decoder {$decoder} Channel {$channel} (DMX {$lampDmxStart}-{$lampDmxEnd}) BENTROK dengan POMPA Decoder {$kf['decoder_id']} Channel {$kf['channel_id']} (DMX {$pumpDmx})! Gunakan channel yang berbeda.";
                    session()->flash('error', $errorMsg);
                    $this->dispatch('show-error', message: $errorMsg);
                    return;
                }
            }
        }
        
        // VALIDASI: Cek timestamp conflict untuk decoder+channel yang sama
        foreach ($this->keyframes as $kf) {
            if ($kf['type'] === 'effect' 
                && isset($kf['decoder_id']) && isset($kf['channel_id'])
                && $kf['decoder_id'] == $decoder 
                && $kf['channel_id'] == $channel
                && $kf['timestamp'] == $timestamp) {
                
                $timestampSeconds = (int) floor($timestamp / 1000);
                $timeFormatted = gmdate('i:s', $timestampSeconds);
                $errorMsg = "❌ CONFLICT! Lampu Decoder {$decoder} Channel {$channel} sudah ada di timestamp {$timeFormatted}. Gunakan timestamp yang berbeda!";
                session()->flash('error', $errorMsg);
                $this->dispatch('show-error', message: $errorMsg);
                return;
            }
        }
        
        $data = [
            'effect_id' => $effectId,
            'effect_name' => $effectName,
            'speed' => (int) $speed,
            'brightness' => (int) $brightness,
        ];
        
        // Check if this is a custom effect (starts with "custom_")
        if (is_string($effectId) && str_starts_with($effectId, 'custom_')) {
            $customEffectId = (int) str_replace('custom_', '', $effectId);
            $customEffect = SavedLightEffect::find($customEffectId);
            
            if ($customEffect) {
                // Add RGB data from saved effect
                $data['rgb_r'] = $customEffect->rgb_r;
                $data['rgb_g'] = $customEffect->rgb_g;
                $data['rgb_b'] = $customEffect->rgb_b;
                $data['is_custom'] = true;
            }
        }
        
        $this->keyframes[] = [
            'timestamp' => (int) $timestamp,
            'type' => 'effect',
            'data' => $data,
            'decoder_id' => (int) $decoder,
            'channel_id' => (int) $channel,
        ];

        usort($this->keyframes, fn ($a, $b) => $a['timestamp'] <=> $b['timestamp']);

        // Safe conversion for gmdate
        $timestampSeconds = (int) floor($timestamp / 1000);
        $timeFormatted = gmdate('i:s', $timestampSeconds);
        session()->flash('message', "Effect '{$effectName}' ditambahkan di waktu {$timeFormatted} (Decoder {$decoder}, Channel {$channel}, Speed: {$speed}%, Brightness: {$brightness}%)");
    }
    
    // NEW: Add effect keyframe with duration (start + end time)
    public function addEffectKeyframeWithDuration($effectId, $effectName, $startMs, $endMs, $speed = 50, $brightness = 100, $decoder = 1, $channel = 1, $rgbR = null, $rgbG = null, $rgbB = null)
    {
        // If no end time, just add single keyframe
        if (!$endMs || $endMs <= $startMs) {
            $this->addEffectKeyframe($effectId, $effectName, $startMs, $speed, $brightness, $decoder, $channel);
            return;
        }
        
        // VALIDASI: Cek TIME RANGE OVERLAP untuk decoder+channel yang sama
        foreach ($this->keyframes as $kf) {
            if ($kf['type'] === 'effect' 
                && isset($kf['decoder_id']) && isset($kf['channel_id'])
                && $kf['decoder_id'] == $decoder 
                && $kf['channel_id'] == $channel) {
                
                // Cari END time dari keyframe ini (cari effect_off yang matching)
                $existingStart = $kf['timestamp'];
                $existingEnd = null;
                
                foreach ($this->keyframes as $offKf) {
                    if ($offKf['type'] === 'effect_off'
                        && isset($offKf['decoder_id']) && isset($offKf['channel_id'])
                        && $offKf['decoder_id'] == $decoder
                        && $offKf['channel_id'] == $channel
                        && $offKf['timestamp'] > $existingStart) {
                        $existingEnd = $offKf['timestamp'];
                        break;
                    }
                }
                
                // Jika tidak ada END, berarti effect nyala sampai akhir show
                if (!$existingEnd) {
                    $existingEnd = $this->duration * 1000;
                }
                
                // Check overlap: (newStart < existingEnd) AND (newEnd > existingStart)
                if ($startMs < $existingEnd && $endMs > $existingStart) {
                    $existingStartSec = floor($existingStart / 1000);
                    $existingEndSec = floor($existingEnd / 1000);
                    $newStartSec = floor($startMs / 1000);
                    $newEndSec = floor($endMs / 1000);
                    
                    $errorMsg = "❌ TIME CONFLICT! Effect '{$effectName}' Decoder {$decoder} Channel {$channel} ({$newStartSec}s-{$newEndSec}s) OVERLAP dengan effect yang sudah ada ({$existingStartSec}s-{$existingEndSec}s)! Gunakan waktu di luar range {$existingStartSec}-{$existingEndSec}.";
                    session()->flash('error', $errorMsg);
                    $this->dispatch('show-error', message: $errorMsg);
                    return;
                }
            }
        }
        
        // Add START keyframe
        $data = [
            'effect_id' => $effectId,
            'effect_name' => $effectName,
            'speed' => (int) $speed,
            'brightness' => (int) $brightness,
        ];
        
        // Check if this is a custom effect (has RGB data)
        if ($rgbR !== null && $rgbG !== null && $rgbB !== null) {
            $data['rgb_r'] = (int) $rgbR;
            $data['rgb_g'] = (int) $rgbG;
            $data['rgb_b'] = (int) $rgbB;
            $data['is_custom'] = true;
        }
        
        $this->keyframes[] = [
            'timestamp' => (int) $startMs,
            'type' => 'effect',
            'data' => $data,
            'decoder_id' => (int) $decoder,
            'channel_id' => (int) $channel,
        ];
        
        // Add END keyframe (turn off)
        $this->keyframes[] = [
            'timestamp' => (int) $endMs,
            'type' => 'effect_off',
            'data' => [],
            'decoder_id' => (int) $decoder,
            'channel_id' => (int) $channel,
        ];
        
        usort($this->keyframes, fn ($a, $b) => $a['timestamp'] <=> $b['timestamp']);
        
        $startSec = floor($startMs / 1000);
        $endSec = floor($endMs / 1000);
        $duration = $endSec - $startSec;
        session()->flash('message', "✅ Effect '{$effectName}' ditambahkan! Nyala di detik {$startSec}s, mati di detik {$endSec}s (durasi: {$duration}s)");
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
        
        // Check if audio uploaded via NATIVE upload (fast!)
        if ($this->audioPreviewPath) {
            // Native upload already saved file, just use the path
            $audioPath = $this->audioPreviewPath;
            \Log::info('[SAVE SHOW] Using native upload path: ' . $audioPath);
        } 
        // Fallback: Check if audio uploaded via OLD Livewire upload
        elseif ($this->audioFile) {
            // Save directly to public folder for FAST upload (no Livewire chunking overhead)
            $extension = $this->audioFile->getClientOriginalExtension();
            $filename = time().'_'.uniqid().'.'.$extension;

            try {
                // Store to public disk first (this uses Livewire's optimized upload)
                $tempPath = $this->audioFile->storeAs('audio', $filename, 'public');
                
                // Audio path for database (will be served via /storage/audio/filename.mp3)
                $audioPath = 'audio/' . $filename;
                
                \Log::info('[SAVE SHOW] Audio saved to storage/app/public/audio: ' . $audioPath);
            } catch (\Exception $e) {
                \Log::error('[SAVE SHOW] Audio file save error: '.$e->getMessage());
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
            'source' => 'choreography', // Mark as choreography show (with audio)
        ]);

        foreach ($this->keyframes as $keyframe) {
            $show->keyframes()->create($keyframe);
        }

        ActivityLog::create([
            'action' => 'Create Show',
            'description' => "Created new show: {$this->name}",
            'ip_address' => request()->ip(),
        ]);

        // DON'T clean up audioPreviewPath - it's the FINAL audio file now (native upload)!
        // Only clean up if it was a TEMP preview file (old Livewire upload)
        // We can tell by checking if path contains 'temp/'
        if ($this->audioPreviewPath && str_contains($this->audioPreviewPath, 'temp/')) {
            \Log::info('[SAVE SHOW] Cleaning up temp file: ' . $this->audioPreviewPath);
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
            // Duration will be set from frontend via localStorage
            // Default to 1 second temporarily (will be updated immediately)
            $this->duration = 1;
            $this->audioUploaded = true;

            // Store temporary file for preview with simple unique name
            $extension = $this->audioFile->getClientOriginalExtension();
            $tempFilename = 'preview_'.uniqid().'.'.$extension;
            $this->audioPreviewPath = $this->audioFile->storeAs('temp', $tempFilename, 'public');

            // Auto-generate default name if empty
            if (empty($this->name)) {
                $filename = $this->audioFile->getClientOriginalName();
                $this->name = pathinfo($filename, PATHINFO_FILENAME);
            }
            
            // Dispatch event to trigger duration check from localStorage
            $this->dispatch('audio-uploaded');
            $this->dispatch('success', message: '✅ Audio uploaded successfully!');
        } catch (\Exception $e) {
            \Log::error('Audio upload error: ' . $e->getMessage());
            $this->dispatch('error', message: 'Failed to upload audio: ' . $e->getMessage());
        }
    }
    
    public function updateDuration($duration)
    {
        $this->duration = (int) $duration;
        $this->dispatch('success', message: "Duration detected: {$duration} seconds");
    }

    // NEW: Load uploaded audio from native AJAX upload
    public function loadNativeUpload($audioPath, $filename, $duration)
    {
        \Log::info('[Livewire] Loading native upload', [
            'audioPath' => $audioPath,
            'filename' => $filename,
            'duration' => $duration
        ]);
        
        $this->audioPreviewPath = $audioPath;
        $this->audioUploaded = true;
        $this->duration = (int) $duration;
        $this->name = pathinfo($filename, PATHINFO_FILENAME);
        
        \Log::info('[Livewire] Native upload loaded successfully');
    }

    public function render()
    {
        $savedEffects = SavedLightEffect::orderBy('created_at', 'desc')->get();
        
        // Get decoders and channels from database
        $decoders = \App\Models\Decoder::with('channels')->orderBy('id')->get();
        
        \Log::info('ChoreographyEditor render', [
            'savedEffects_count' => $savedEffects->count(),
            'savedEffects' => $savedEffects->toArray(),
            'decoders_count' => $decoders->count(),
        ]);
        
        return view('livewire.choreography-editor', [
            'savedEffects' => $savedEffects,
            'decoders' => $decoders,
        ]);
    }
    
    // Get channels for selected decoder (for effect/pump)
    public function getChannelsForEffectDecoder()
    {
        if (!$this->effectDecoder) {
            return [];
        }
        
        return \App\Models\DecoderChannel::where('decoder_id', $this->effectDecoder)
            ->orderBy('channel_number')
            ->get();
    }
    
    public function getChannelsForPumpDecoder()
    {
        if (!$this->pumpDecoder) {
            return [];
        }
        
        return \App\Models\DecoderChannel::where('decoder_id', $this->pumpDecoder)
            ->orderBy('channel_number')
            ->get();
    }
}

<?php

namespace App\Livewire;

use App\Models\Show;
use App\Models\Decoder;
use App\Models\DecoderChannel;
use App\Models\ActivityLog;
use Livewire\Component;

class ShowDecoderEditor extends Component
{
    public $showId;
    public $show;
    
    // Show info
    public $name;
    public $description;
    public $duration = 60; // Default 60 seconds
    
    // Keyframes
    public $keyframes = [];
    
    // Add keyframe form
    public $addKeyframeModal = false;
    public $keyframeType = 'effect'; // 'effect' or 'pump'
    public $keyframeStartTime = 0; // Start time in seconds
    public $keyframeEndTime = 0; // End time in seconds
    
    // Effect keyframe fields
    public $effectDecoderId;
    public $effectChannelId;
    public $effectId = 1;
    public $effectSpeed = 50;
    public $effectBrightness = 100;
    
    // Pump keyframe fields
    public $pumpDecoderId;
    public $pumpChannelId;
    public $pumpSpeed = 100;

    public function mount($id = null)
    {
        if ($id) {
            // Edit mode
            $this->showId = $id;
            $this->show = Show::with('keyframes')->findOrFail($id);
            
            // Check if this is an effect-tester show
            if ($this->show->source !== 'effect-tester') {
                abort(403, 'This show cannot be edited here');
            }
            
            $this->name = $this->show->name;
            $this->description = $this->show->description;
            $this->duration = $this->show->duration;
            
            // Load keyframes
            $this->keyframes = $this->show->keyframes()
                ->orderBy('timestamp')
                ->get()
                ->map(function($kf) {
                    // Data is already decoded by Eloquent casts or stored as array
                    $data = is_string($kf->data) ? json_decode($kf->data, true) : $kf->data;
                    
                    return [
                        'id' => $kf->id,
                        'timestamp' => $kf->timestamp,
                        'type' => $kf->type,
                        'data' => $data,
                    ];
                })
                ->toArray();
        }
    }
    
    public function openAddKeyframeModal()
    {
        $this->addKeyframeModal = true;
    }
    
    public function closeAddKeyframeModal()
    {
        $this->addKeyframeModal = false;
        $this->reset([
            'keyframeType', 'keyframeStartTime', 'keyframeEndTime',
            'effectDecoderId', 'effectChannelId', 'effectId', 'effectSpeed', 'effectBrightness',
            'pumpDecoderId', 'pumpChannelId', 'pumpSpeed'
        ]);
    }
    
    public function addKeyframe()
    {
        // Validate
        $this->validate([
            'keyframeStartTime' => 'required|numeric|min:0|max:' . $this->duration,
            'keyframeEndTime' => 'required|numeric|min:0|max:' . $this->duration . '|gte:keyframeStartTime',
        ], [
            'keyframeEndTime.gte' => 'End time must be greater than or equal to start time',
        ]);
        
        $data = [];
        
        if ($this->keyframeType === 'effect') {
            $this->validate([
                'effectDecoderId' => 'required',
                'effectChannelId' => 'required',
            ]);
            
            $decoder = Decoder::findOrFail($this->effectDecoderId);
            $channel = DecoderChannel::findOrFail($this->effectChannelId);
            
            $data = [
                'effect' => $this->effectId,
                'decoder' => $decoder->id,
                'channel' => $channel->channel_number,
                'speed' => $this->effectSpeed,
                'brightness' => $this->effectBrightness,
            ];
        }
        elseif ($this->keyframeType === 'pump') {
            $this->validate([
                'pumpDecoderId' => 'required',
                'pumpChannelId' => 'required',
            ]);
            
            $decoder = Decoder::findOrFail($this->pumpDecoderId);
            $channel = DecoderChannel::findOrFail($this->pumpChannelId);
            
            $data = [
                'decoder' => $decoder->id,
                'channel' => $channel->channel_number,
                'speed' => $this->pumpSpeed,
            ];
        }
        
        // Add START keyframe (convert seconds to milliseconds)
        $startMs = $this->keyframeStartTime * 1000;
        
        $this->keyframes[] = [
            'id' => 'temp_' . uniqid(),
            'timestamp' => $startMs,
            'type' => $this->keyframeType,
            'data' => $data,
        ];
        
        // Add END keyframe (turn off) if end time is different from start time
        if ($this->keyframeEndTime > $this->keyframeStartTime) {
            $endMs = $this->keyframeEndTime * 1000;
            
            $this->keyframes[] = [
                'id' => 'temp_' . uniqid(),
                'timestamp' => $endMs,
                'type' => $this->keyframeType === 'effect' ? 'effect_off' : 'pump',
                'data' => [
                    'decoder' => $data['decoder'],
                    'channel' => $data['channel'],
                    'speed' => 0, // For pump, set speed to 0
                ],
            ];
        }
        
        // Sort by timestamp
        usort($this->keyframes, function($a, $b) {
            return $a['timestamp'] - $b['timestamp'];
        });
        
        $this->closeAddKeyframeModal();
        session()->flash('message', 'Keyframe added!');
    }
    
    public function removeKeyframe($index)
    {
        unset($this->keyframes[$index]);
        $this->keyframes = array_values($this->keyframes); // Re-index
        session()->flash('message', 'Keyframe removed!');
    }
    
    public function save()
    {
        // Validate
        $this->validate([
            'name' => 'required|min:3',
            'duration' => 'required|numeric|min:1|max:600',
        ]);
        
        if ($this->showId) {
            // Update existing show
            $this->show->update([
                'name' => $this->name,
                'description' => $this->description,
                'duration' => $this->duration,
            ]);
            
            // Delete old keyframes
            $this->show->keyframes()->delete();
            
            // Create new keyframes
            foreach ($this->keyframes as $kf) {
                $this->show->keyframes()->create([
                    'timestamp' => $kf['timestamp'],
                    'type' => $kf['type'],
                    'data' => json_encode($kf['data']),
                ]);
            }
            
            ActivityLog::create([
                'action' => 'Update Show (Decoder Editor)',
                'description' => "Updated effect show: {$this->name}",
                'ip_address' => request()->ip(),
            ]);
            
            session()->flash('message', 'Show updated successfully!');
        }
        else {
            // Create new show
            $show = Show::create([
                'name' => $this->name,
                'description' => $this->description,
                'audio_file' => null,
                'thumbnail' => null,
                'duration' => $this->duration,
                'source' => 'effect-tester',
            ]);
            
            // Create keyframes
            foreach ($this->keyframes as $kf) {
                $show->keyframes()->create([
                    'timestamp' => $kf['timestamp'],
                    'type' => $kf['type'],
                    'data' => json_encode($kf['data']),
                ]);
            }
            
            ActivityLog::create([
                'action' => 'Create Show (Decoder Editor)',
                'description' => "Created effect show: {$this->name}",
                'ip_address' => request()->ip(),
            ]);
            
            session()->flash('message', 'Show created successfully!');
        }
        
        return redirect()->route('show.decoder.config');
    }
    
    public function getChannelsForDecoder($decoderId)
    {
        if (!$decoderId) return [];
        
        return DecoderChannel::where('decoder_id', $decoderId)
            ->orderBy('channel_number')
            ->get();
    }

    public function render()
    {
        $decoders = Decoder::orderBy('id')->get();
        
        return view('components.⚡show-decoder-editor', [
            'decoders' => $decoders,
        ]);
    }
}

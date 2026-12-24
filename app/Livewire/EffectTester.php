<?php

namespace App\Livewire;

use App\Models\Decoder;
use App\Models\DecoderChannel;
use App\Services\Esp32Service;
use Livewire\Component;

class EffectTester extends Component
{
    public $effectDecoderId = null;
    public $effectChannelId = null;
    public $effectId = 1;
    public $effectSpeed = 50;
    public $effectBrightness = 100;
    
    // Properties for save as show
    public $showSaveModal = false;
    public $showName = '';
    public $showDescription = '';
    public $effectDuration = 10; // Duration in seconds
    
    // For displaying MQTT broker info
    public $mqttBroker;

    public function mount()
    {
        $this->mqttBroker = config('mqtt.host', env('MQTT_HOST', 'localhost'));
    }

    public function playEffect()
    {
        if (!$this->effectDecoderId || !$this->effectChannelId) {
            session()->flash('error', 'Please select decoder and channel!');
            return;
        }
        
        $decoder = Decoder::findOrFail($this->effectDecoderId);
        $channel = DecoderChannel::findOrFail($this->effectChannelId);
        
        try {
            // Use MQTT service - create instance directly
            $esp32Service = app(Esp32Service::class);
            
            $esp32Service->playEffect(
                $decoder->id,
                $channel->channel_number,
                $this->effectId,
                $this->effectSpeed,
                $this->effectBrightness
            );
            
            session()->flash('message', "Effect {$this->effectId} playing on Decoder {$decoder->id} Channel {$channel->channel_number}!");
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to send MQTT command: ' . $e->getMessage());
        }
    }

    public function stopEffect()
    {
        try {
            // Use MQTT service to stop all effects
            $esp32Service = app(Esp32Service::class);
            $esp32Service->stopEffect();
            session()->flash('message', 'Effect stopped!');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to send MQTT command: ' . $e->getMessage());
        }
    }
    
    public function openSaveModal()
    {
        if (!$this->effectDecoderId || !$this->effectChannelId) {
            session()->flash('error', 'Please select decoder and channel first!');
            return;
        }
        
        $this->showSaveModal = true;
    }
    
    public function closeSaveModal()
    {
        $this->showSaveModal = false;
        $this->reset(['showName', 'showDescription', 'effectDuration']);
    }
    
    public function saveAsShow()
    {
        // Validate
        $this->validate([
            'showName' => 'required|min:3',
            'effectDuration' => 'required|numeric|min:1|max:300',
        ]);
        
        if (!$this->effectDecoderId || !$this->effectChannelId) {
            session()->flash('error', 'Please select decoder and channel!');
            return;
        }
        
        $decoder = Decoder::findOrFail($this->effectDecoderId);
        $channel = DecoderChannel::findOrFail($this->effectChannelId);
        
        // Create show
        $show = \App\Models\Show::create([
            'name' => $this->showName,
            'description' => $this->showDescription ?: "Effect {$this->effectId} on Decoder {$decoder->id} Channel {$channel->channel_number}",
            'audio_file' => null, // No audio for effect-tester shows
            'thumbnail' => null,
            'duration' => $this->effectDuration,
            'source' => 'effect-tester',
        ]);
        
        // Create keyframe for effect start (at 0 seconds)
        $show->keyframes()->create([  
            'timestamp' => 0,
            'type' => 'effect',
            'data' => json_encode([
                'effect' => $this->effectId,
                'decoder' => $decoder->id,
                'channel' => $channel->channel_number,
                'speed' => $this->effectSpeed,
                'brightness' => $this->effectBrightness,
            ]),
        ]);
        
        // Create keyframe for effect stop (at duration)
        $show->keyframes()->create([
            'timestamp' => $this->effectDuration * 1000, // Convert to milliseconds
            'type' => 'effect_off', // Use 'effect_off' instead of 'effect_stop'
            'data' => json_encode([
                'decoder' => $decoder->id,
                'channel' => $channel->channel_number,
            ]),
        ]);
        
        // Log activity
        \App\Models\ActivityLog::create([
            'action' => 'Create Show (Effect Tester)',
            'description' => "Created show from Effect Tester: {$this->showName}",
            'ip_address' => request()->ip(),
        ]);
        
        session()->flash('message', "Show '{$this->showName}' saved successfully!");
        
        // Redirect to Show Decoder Config (not Show Manager)
        return redirect()->route('show.decoder.config');
    }

    public function getChannelsForDecoder()
    {
        if (!$this->effectDecoderId) {
            return [];
        }
        
        return DecoderChannel::where('decoder_id', $this->effectDecoderId)
            ->orderBy('channel_number')
            ->get();
    }

    public function render()
    {
        $decoders = Decoder::orderBy('id')->get();
        
        return view('components.⚡effect-tester', [
            'decoders' => $decoders,
        ]);
    }
}

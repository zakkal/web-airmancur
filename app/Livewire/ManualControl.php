<?php

namespace App\Livewire;

use App\Models\ActivityLog;
use App\Models\ColorPreset;
use App\Models\LedState;
use App\Models\PumpState;
use App\Services\Esp32Service;
use Livewire\Component;

class ManualControl extends Component
{
    // NEW: Decoder & Channel Selection
    public $selectedDecoderId = 1;
    public $selectedChannelId = 1;
    
    public $red = 0;

    public $green = 0;

    public $blue = 0;

    public $brightness = 100;

    public $ledOn = false;

    public $pump1Speed = 0;

    public $pump2Speed = 0;

    public $pump3Speed = 0;

    public $pump1On = false;

    public $pump2On = false;

    public $pump3On = false;

    // Effects
    public $selectedEffect = 0;

    public $effectRunning = false;

    public $effectSpeed = 50;

    public $masterBrightness = 100;

    // Pump (single relay)
    public $pumpOn = false;

    public $colorPresets;

    public function mount()
    {
        $ledState = LedState::first();
        if ($ledState) {
            $this->red = $ledState->red;
            $this->green = $ledState->green;
            $this->blue = $ledState->blue;
            $this->brightness = $ledState->brightness;
            $this->ledOn = $ledState->is_on;
        }

        $pump1 = PumpState::where('pump_number', 1)->first();
        $pump2 = PumpState::where('pump_number', 2)->first();
        $pump3 = PumpState::where('pump_number', 3)->first();

        if ($pump1) {
            $this->pump1Speed = $pump1->speed;
            $this->pump1On = $pump1->is_on;
        }
        if ($pump2) {
            $this->pump2Speed = $pump2->speed;
            $this->pump2On = $pump2->is_on;
        }
        if ($pump3) {
            $this->pump3Speed = $pump3->speed;
            $this->pump3On = $pump3->is_on;
        }

        $this->colorPresets = ColorPreset::all();
    }

    public function toggleLed()
    {
        $this->ledOn = ! $this->ledOn;
        $this->updateLed();
    }

    public function setQuickColor($r, $g, $b)
    {
        $this->red = $r;
        $this->green = $g;
        $this->blue = $b;
        $this->ledOn = true;
        $this->updateLed();
    }

    public function updateLed()
    {
        $esp32Service = app(Esp32Service::class);

        if ($this->ledOn) {
            // NEW: Get decoder and channel info
            $decoder = \App\Models\Decoder::find($this->selectedDecoderId);
            $channel = \App\Models\DecoderChannel::find($this->selectedChannelId);
            
            if (!$decoder || !$channel) {
                session()->flash('error', 'Please select decoder and channel!');
                return;
            }
            
            // Send RGB color with decoder+channel
            $esp32Service->setColor($this->red, $this->green, $this->blue, $decoder->id, $channel->channel_number);
        } else {
            // Turn off channel
            $channel = \App\Models\DecoderChannel::find($this->selectedChannelId);
            if ($channel) {
                $decoder = \App\Models\Decoder::find($this->selectedDecoderId);
                // Send black (off) color
                $esp32Service->setColor(0, 0, 0, $decoder->id, $channel->channel_number);
            }
        }

        LedState::updateOrCreate(
            ['id' => 1],
            [
                'red' => $this->red,
                'green' => $this->green,
                'blue' => $this->blue,
                'brightness' => $this->brightness,
                'is_on' => $this->ledOn,
            ]
        );

        ActivityLog::create([
            'action' => 'LED Control',
            'description' => "LED set to RGB({$this->red}, {$this->green}, {$this->blue}), Brightness: {$this->brightness}% on Decoder {$this->selectedDecoderId} Channel {$this->selectedChannelId}",
            'ip_address' => request()->ip(),
        ]);
    }

    public function controlPump($pumpNumber, $speed, $isOn)
    {
        // NEW: Get decoder and channel for this pump
        $decoder = \App\Models\Decoder::find($this->selectedDecoderId);
        $channel = \App\Models\DecoderChannel::find($this->selectedChannelId);
        
        if (!$decoder || !$channel) {
            session()->flash('error', 'Please select decoder and channel!');
            return;
        }
        
        $esp32Service = app(Esp32Service::class);
        $esp32Service->controlPump($pumpNumber, $isOn ? $speed : 0, $decoder->id, $channel->channel_number);

        PumpState::updateOrCreate(
            ['pump_number' => $pumpNumber],
            ['speed' => $speed, 'is_on' => $isOn]
        );

        ActivityLog::create([
            'action' => 'Pump Control',
            'description' => "Pump {$pumpNumber} set to ".($isOn ? "{$speed}%" : 'OFF')." on Decoder {$decoder->id} Channel {$channel->channel_number}",
            'ip_address' => request()->ip(),
        ]);
    }

    public function updatePump1()
    {
        $this->controlPump(1, $this->pump1Speed, $this->pump1On);
    }

    public function updatePump2()
    {
        $this->controlPump(2, $this->pump2Speed, $this->pump2On);
    }

    public function updatePump3()
    {
        $this->controlPump(3, $this->pump3Speed, $this->pump3On);
    }

    // ===== NEW: Effect Controls =====

    public function startEffect()
    {
        if ($this->selectedEffect == 0) {
            session()->flash('error', 'Please select an effect first!');
            return;
        }

        // NEW: Get decoder and channel
        $decoder = \App\Models\Decoder::find($this->selectedDecoderId);
        $channel = \App\Models\DecoderChannel::find($this->selectedChannelId);
        
        if (!$decoder || !$channel) {
            session()->flash('error', 'Please select decoder and channel!');
            return;
        }

        $esp32Service = app(Esp32Service::class);
        $success = $esp32Service->startEffect($this->selectedEffect, $decoder->id, $channel->channel_number);

        if ($success) {
            $this->effectRunning = true;
            session()->flash('message', "Effect {$this->selectedEffect} started on Decoder {$decoder->id} Channel {$channel->channel_number}!");

            ActivityLog::create([
                'action' => 'Effect Started',
                'description' => "Effect {$this->selectedEffect} started on Decoder {$decoder->id} Channel {$channel->channel_number}",
                'ip_address' => request()->ip(),
            ]);
        } else {
            session()->flash('error', 'Failed to start effect. ESP32 not responding.');
        }
    }

    public function stopEffect()
    {
        $esp32Service = app(Esp32Service::class);
        $success = $esp32Service->stopEffect();

        if ($success) {
            $this->effectRunning = false;
            session()->flash('message', 'Effect stopped!');

            ActivityLog::create([
                'action' => 'Effect Stopped',
                'description' => 'Effect stopped',
                'ip_address' => request()->ip(),
            ]);
        }
    }

    public function updateEffectSpeed()
    {
        $esp32Service = app(Esp32Service::class);
        $esp32Service->setEffectSpeed($this->effectSpeed);
    }

    public function updateMasterBrightness()
    {
        $esp32Service = app(Esp32Service::class);
        $esp32Service->setMasterBrightness($this->masterBrightness);
    }

    // ===== NEW: Pump Control (Single Relay) =====

    public function togglePump()
    {
        $this->pumpOn = ! $this->pumpOn;

        $esp32Service = app(Esp32Service::class);
        if ($this->pumpOn) {
            $esp32Service->pumpOn();
        } else {
            $esp32Service->pumpOff();
        }

        ActivityLog::create([
            'action' => 'Pump Control',
            'description' => 'Pump '.($this->pumpOn ? 'ON' : 'OFF'),
            'ip_address' => request()->ip(),
        ]);
    }

    // Get channels for selected decoder
    public function getChannelsForDecoder()
    {
        if (!$this->selectedDecoderId) {
            return [];
        }
        
        return \App\Models\DecoderChannel::where('decoder_id', $this->selectedDecoderId)
            ->orderBy('channel_number')
            ->get();
    }

    public function render()
    {
        $decoders = \App\Models\Decoder::orderBy('id')->get();
        $channels = $this->getChannelsForDecoder();
        
        return view('livewire.manual-control', [
            'decoders' => $decoders,
            'channels' => $channels,
        ]);
    }
}

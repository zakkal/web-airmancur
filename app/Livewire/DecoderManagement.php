<?php

namespace App\Livewire;

use App\Models\Decoder;
use App\Models\DecoderChannel;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class DecoderManagement extends Component
{
    // Modals
    public $showAddDecoderModal = false;
    public $showEditDecoderModal = false;
    public $showAddChannelModal = false;
    public $showEditChannelModal = false;
    
    // Decoder form fields
    public $decoderId;
    public $decoderName = '';
    public $decoderDescription = '';
    public $decoderDmxStart = 1;
    public $decoderChannelCount = 30; // Default 30 channels
    public $autoCreateChannels = true; // Auto-create channels on decoder save
    
    // Channel form fields
    public $channelId;
    public $channelDecoderId;
    public $channelNumber;
    public $channelName = '';
    public $channelType = 'lamp';
    public $channelDescription = '';
    
    // UI State
    public $selectedDecoderId = null; // Decoder yang sedang di-manage channels nya
    public $expandedDecoders = []; // Array decoder IDs yang di-expand channel list nya
    public $activeTab = 'decoders'; // 'decoders' or 'effects'
    
    // Effects Tab Properties
    public $effectDecoderId = null;
    public $effectChannelId = null;
    public $effectId = 1; // 1-9 (built-in ESP32 effects)
    public $effectSpeed = 50;
    public $effectBrightness = 100;
    
    public $esp32Ip;

    public function mount()
    {
        // Get ESP32 IP from .env
        $this->esp32Ip = env('ESP32_IP', '192.168.43.161');
    }

    // Toggle show/hide channels untuk decoder
    public function toggleChannels($decoderId)
    {
        if (in_array($decoderId, $this->expandedDecoders)) {
            // Hide
            $this->expandedDecoders = array_filter($this->expandedDecoders, fn($id) => $id != $decoderId);
        } else {
            // Show
            $this->expandedDecoders[] = $decoderId;
        }
    }

    // Open Add Channel Modal
    public function openAddChannelModal($decoderId)
    {
        $this->reset(['channelNumber', 'channelName', 'channelType', 'channelDescription']);
        $this->channelDecoderId = $decoderId;
        $this->channelType = 'lamp';
        $this->showAddChannelModal = true;
    }

    // Save New Channel
    public function saveChannel()
    {
        $this->validate([
            'channelDecoderId' => 'required|exists:decoders,id',
            'channelNumber' => 'required|integer|min:1|max:30',
            'channelName' => 'nullable|string|max:255',
            'channelType' => 'required|in:lamp,pump',
            'channelDescription' => 'nullable|string',
        ]);

        // Check if channel number already exists for this decoder
        $exists = DecoderChannel::where('decoder_id', $this->channelDecoderId)
            ->where('channel_number', $this->channelNumber)
            ->exists();

        if ($exists) {
            session()->flash('error', 'Channel ' . $this->channelNumber . ' already exists for this decoder!');
            return;
        }

        DecoderChannel::create([
            'decoder_id' => $this->channelDecoderId,
            'channel_number' => $this->channelNumber,
            'name' => $this->channelName,
            'type' => $this->channelType,
            'description' => $this->channelDescription,
        ]);

        $this->showAddChannelModal = false;
        session()->flash('message', 'Channel created successfully!');
    }

    // Open Add Decoder Modal
    public function openAddDecoderModal()
    {
        $this->reset(['decoderName', 'decoderDescription', 'decoderDmxStart', 'decoderChannelCount']);
        $this->decoderDmxStart = 1;
        $this->decoderChannelCount = 30;
        $this->autoCreateChannels = true;
        $this->showAddDecoderModal = true;
    }

    // Save New Decoder
    public function saveDecoder()
    {
        $this->validate([
            'decoderName' => 'required|string|max:255',
            'decoderDescription' => 'nullable|string',
            'decoderDmxStart' => 'required|integer|min:1|max:512',
            'decoderChannelCount' => 'required|integer|min:1|max:30',
        ]);

        $decoder = Decoder::create([
            'name' => $this->decoderName,
            'description' => $this->decoderDescription,
            'dmx_start_address' => $this->decoderDmxStart,
            'channel_count' => $this->decoderChannelCount,
        ]);

        // Auto-create channels if enabled
        if ($this->autoCreateChannels) {
            for ($ch = 1; $ch <= $this->decoderChannelCount; $ch++) {
                $dmxAddr = $this->decoderDmxStart + (($ch - 1) * 3); // RGB = 3 DMX per channel
                
                DecoderChannel::create([
                    'decoder_id' => $decoder->id,
                    'channel_number' => $ch,
                    'name' => "{$this->decoderName} CH{$ch}",
                    'dmx_address' => $dmxAddr,
                    'type' => 'lamp', // Default to lamp (RGB)
                ]);
            }
            
            session()->flash('message', "Decoder created with {$this->decoderChannelCount} channels!");
        } else {
            session()->flash('message', 'Decoder created! Add channels manually.');
        }

        $this->showAddDecoderModal = false;
    }

    // Open Edit Decoder Modal
    public function openEditDecoderModal($decoderId)
    {
        $decoder = Decoder::findOrFail($decoderId);
        $this->decoderId = $decoder->id;
        $this->decoderName = $decoder->name;
        $this->decoderDescription = $decoder->description;
        $this->decoderDmxStart = $decoder->dmx_start_address;
        $this->decoderChannelCount = $decoder->channel_count ?? $decoder->channels()->count();
        $this->showEditDecoderModal = true;
    }

    // Update Decoder
    public function updateDecoder()
    {
        $this->validate([
            'decoderName' => 'required|string|max:255',
            'decoderDescription' => 'nullable|string',
            'decoderDmxStart' => 'required|integer|min:1|max:512',
            'decoderChannelCount' => 'required|integer|min:1|max:30',
        ]);

        $decoder = Decoder::findOrFail($this->decoderId);
        $decoder->update([
            'name' => $this->decoderName,
            'description' => $this->decoderDescription,
            'dmx_start_address' => $this->decoderDmxStart,
            'channel_count' => $this->decoderChannelCount,
        ]);

        $this->showEditDecoderModal = false;
        session()->flash('message', 'Decoder updated successfully!');
    }

    // Delete Decoder
    public function deleteDecoder($decoderId)
    {
        try {
            DB::beginTransaction();
            
            $decoder = Decoder::findOrFail($decoderId);
            $decoder->delete(); // Cascade delete akan hapus semua channels
            
            // REORDER: Shift all decoders with ID > deleted ID down by 1
            $higherDecoders = Decoder::where('id', '>', $decoderId)->orderBy('id')->get();
            
            foreach ($higherDecoders as $higherDecoder) {
                $oldId = $higherDecoder->id;
                $newId = $oldId - 1;
                
                // Update channels first (foreign key)
                DB::table('decoder_channels')
                    ->where('decoder_id', $oldId)
                    ->update(['decoder_id' => $newId]);
                
                // Update decoder ID
                DB::table('decoders')
                    ->where('id', $oldId)
                    ->update(['id' => $newId]);
            }
            
            DB::commit();
            session()->flash('message', 'Decoder deleted and IDs reordered successfully!');
            
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Failed to delete decoder: ' . $e->getMessage());
        }
    }

    // Open Edit Channel Modal
    public function openEditChannelModal($channelId)
    {
        $channel = DecoderChannel::with('decoder')->findOrFail($channelId);
        $this->channelId = $channel->id;
        $this->channelDecoderId = $channel->decoder_id;
        $this->channelNumber = $channel->channel_number;
        $this->channelName = $channel->name;
        $this->channelType = $channel->type;
        $this->channelDescription = $channel->description;
        $this->showEditChannelModal = true;
    }

    // Update Channel
    public function updateChannel()
    {
        $this->validate([
            'channelName' => 'nullable|string|max:255',
            'channelType' => 'required|in:lamp,pump',
            'channelDescription' => 'nullable|string',
        ]);

        $channel = DecoderChannel::findOrFail($this->channelId);
        $channel->update([
            'name' => $this->channelName,
            'type' => $this->channelType,
            'description' => $this->channelDescription,
        ]);

        $this->showEditChannelModal = false;
        session()->flash('message', 'Channel updated successfully!');
    }

    // Delete Channel (permanent delete)
    public function deleteChannel($channelId)
    {
        $channel = DecoderChannel::findOrFail($channelId);
        $channel->delete();
        session()->flash('message', 'Channel deleted successfully!');
    }
    
    // Switch Tab
    public function switchTab($tab)
    {
        $this->activeTab = $tab;
    }
    
    // Play Effect (send to ESP32 via MQTT)
    public function playEffect()
    {
        if (!$this->effectDecoderId || !$this->effectChannelId) {
            session()->flash('error', 'Please select decoder and channel!');
            return;
        }
        
        $decoder = Decoder::findOrFail($this->effectDecoderId);
        $channel = DecoderChannel::findOrFail($this->effectChannelId);
        
        // Send to ESP32 via MQTT
        try {
            $esp32Service = app(\App\Services\Esp32Service::class);
            
            // Start effect
            $success = $esp32Service->startEffect(
                $this->effectId, 
                $decoder->id, 
                $channel->channel_number
            );
            
            if (!$success) {
                session()->flash('error', 'Failed to send MQTT command. Check broker connection.');
                return;
            }
            
            // Set speed & brightness
            $esp32Service->setEffectSpeed($this->effectSpeed, $decoder->id, $channel->channel_number);
            $esp32Service->setMasterBrightness($this->effectBrightness, $decoder->id);
            
            session()->flash('message', "Effect {$this->effectId} playing on Decoder {$decoder->id} Channel {$channel->channel_number} via MQTT!");
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to send MQTT command: ' . $e->getMessage());
        }
    }
    
    // Stop Effect (via MQTT)
    public function stopEffect()
    {
        try {
            $esp32Service = app(\App\Services\Esp32Service::class);
            $esp32Service->stopEffect($this->effectDecoderId);
            session()->flash('message', 'Effect stopped via MQTT!');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to stop effect: ' . $e->getMessage());
        }
    }
    
    // Get channels for selected decoder (for effects tab)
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
        $decoders = Decoder::with('channels')->orderBy('id')->get();
        
        return view('components.⚡decoder-management', [
            'decoders' => $decoders,
        ]);
    }
}

<?php

namespace App\Livewire;

use App\Models\DmxLight;
use App\Models\SavedLightEffect;
use App\Services\Esp32Service;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;

class ChannelConfiguration extends Component
{
    public $lights;
    public $showAddModal = false;
    public $editingId = null;
    
    // Form fields
    public $name = '';
    public int $dmx_start_address = 1; // Force integer type
    public $led_type = 'RGB'; // Fixed to RGB only
    
    // Search & Filters
    public $search = '';
    public $filterDecoder = '';
    public $filterType = '';
    public $filterStatus = '';
    
    // Channel Control
    public $selectedLightId = null;
    public $testR = 0;  // Red channel value
    public $testG = 0;  // Green channel value
    public $testB = 0;  // Blue channel value
    public $previewR = 0;
    public $previewG = 0;
    public $previewB = 0;
    
    // Effect controls (UI mockup - not functional yet)
    public int $effectSpeed = 5;  // 1-10 (slow to fast)
    public int $brightness = 100; // 0-100% (redupan)
    public bool $strobeMode = false; // Toggle strobe mode
    
    // Save Effect Modal
    public $showSaveEffectModal = false;
    public $effectName = '';
    public $effectDescription = '';
    
    public $savedEffects; // Collection of saved effects
    
    public $maxChannels = 28; // Max DMX address (Decoder 2 ends at 28)
    public $decoderChannels = 24;

    protected $rules = [
        'name' => 'required|string|max:255',
        'dmx_start_address' => 'required|integer|min:1|max:26', // Max 26 because RGB needs 3 channels (26+3=29, but max is 28)
        'led_type' => 'required|in:RGB',
    ];

    public function mount()
    {
        $this->loadLights();
        $this->savedEffects = collect(); // Initialize empty collection
        
        // Select first light by default
        if ($this->lights->isNotEmpty()) {
            $this->selectLight($this->lights->first()->id);
        }
    }

    public function loadLights()
    {
        // FIXED: NO CACHING COLLECTIONS - Just query directly
        // MySQL query cache will handle repetitive queries automatically
        
        $query = DmxLight::query();

        // Search filter
        if ($this->search) {
            $query->where(function($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('position', 'like', '%' . $this->search . '%')
                  ->orWhere('dmx_start_address', 'like', '%' . $this->search . '%');
            });
        }

        // Decoder filter
        if ($this->filterDecoder === 'decoder1') {
            $query->where('dmx_start_address', '<=', 4);
        } elseif ($this->filterDecoder === 'decoder2') {
            $query->where('dmx_start_address', '>=', 5)->where('dmx_start_address', '<=', 28);
        }

        // Type filter (always RGB for now, but ready for future)
        if ($this->filterType) {
            $query->where('led_type', $this->filterType);
        }

        // Status filter
        if ($this->filterStatus === 'active') {
            $query->where('is_active', true);
        } elseif ($this->filterStatus === 'unused') {
            $query->where('is_active', false);
        }

        $this->lights = $query->ordered()->limit(100)->get();
    }

    public function updatedSearch()
    {
        $this->loadLights();
    }

    public function updatedFilterDecoder()
    {
        $this->loadLights();
    }

    public function updatedFilterType()
    {
        $this->loadLights();
    }

    public function updatedFilterStatus()
    {
        $this->loadLights();
    }
    
    public function updatedBrightness()
    {
        $this->updatePreview();
    }

    public function clearFilters()
    {
        $this->search = '';
        $this->filterDecoder = '';
        $this->filterType = '';
        $this->filterStatus = '';
        $this->loadLights();
    }

    public function openAddModal()
    {
        $this->reset(['name', 'dmx_start_address', 'editingId']);
        $this->led_type = 'RGB'; // Force RGB
        $this->dmx_start_address = $this->suggestNextAddress();
        $this->showAddModal = true;
    }

    public function closeModal()
    {
        $this->showAddModal = false;
        $this->reset(['name', 'dmx_start_address', 'editingId']);
    }

    public function openEditModal($id)
    {
        $light = DmxLight::find($id);
        if ($light) {
            $this->editingId = $id;
            $this->name = $light->name;
            $this->dmx_start_address = $light->dmx_start_address;
            $this->led_type = $light->led_type;
            $this->showAddModal = true;
        }
    }

    public function saveLight()
    {
        $this->validate();

        // Check address overlap
        if ($this->checkAddressOverlap()) {
            $this->dispatch('error', message: 'DMX address overlaps with existing light!');
            return;
        }

        $channelCount = $this->getChannelCount($this->led_type);
        
        if ($this->editingId) {
            // Update existing
            $light = DmxLight::find($this->editingId);
            $light->update([
                'name' => $this->name,
                'dmx_start_address' => $this->dmx_start_address,
                'led_type' => $this->led_type,
                'channel_count' => $channelCount,
            ]);
            $this->dispatch('success', message: 'Light updated successfully!');
        } else {
            // Create new
            $position = DmxLight::max('position') + 1;
            DmxLight::create([
                'name' => $this->name,
                'dmx_start_address' => $this->dmx_start_address,
                'led_type' => $this->led_type,
                'channel_count' => $channelCount,
                'position' => $position,
            ]);
            $this->dispatch('success', message: 'Light added successfully!');
        }

        $this->showAddModal = false;
        $this->loadLights();
    }

    public function deleteLight($id)
    {
        DmxLight::destroy($id);
        $this->loadLights();
        $this->dispatch('success', message: 'Light deleted successfully!');
    }

    public function toggleLight($id)
    {
        $light = DmxLight::find($id);
        if ($light) {
            $light->update(['is_active' => !$light->is_active]);
            $this->loadLights();
        }
    }

    public function selectLight($lightId)
    {
        $this->selectedLightId = $lightId;
        $this->testR = 0;
        $this->testG = 0;
        $this->testB = 0;
        $this->effectSpeed = 5;
        $this->brightness = 100;
        $this->updatePreview();
    }

    public function updatePreview()
    {
        // Apply brightness adjustment to preview
        $brightnessMultiplier = $this->brightness / 100;
        $this->previewR = (int)($this->testR * $brightnessMultiplier);
        $this->previewG = (int)($this->testG * $brightnessMultiplier);
        $this->previewB = (int)($this->testB * $brightnessMultiplier);
    }

    public function applyTest()
    {
        $light = DmxLight::find($this->selectedLightId);
        if (!$light) {
            $this->dispatch('error', message: 'No channel selected!');
            return;
        }

        try {
            $esp32 = app(Esp32Service::class);
            
            // Apply brightness adjustment to RGB values
            $brightnessMultiplier = $this->brightness / 100;
            $adjustedR = (int)($this->testR * $brightnessMultiplier);
            $adjustedG = (int)($this->testG * $brightnessMultiplier);
            $adjustedB = (int)($this->testB * $brightnessMultiplier);
            
            // Channel mapping for ESP32 (1-8):
            // Decoder 1 Address 1-4: ESP32 Channel 1
            // Decoder 2 Address 5+: ESP32 Channel 2, 3, 4, etc
            $espChannel = $this->getESP32Channel($light->dmx_start_address);
            
            // Send RGB values with brightness adjustment to ESP32
            $success = $esp32->setColor($adjustedR, $adjustedG, $adjustedB, $espChannel);
            
            if ($success) {
                $this->dispatch('success', message: "RGB sent! Channel: {$espChannel}, Lampu: {$light->name}, Brightness: {$this->brightness}%");
            } else {
                $this->dispatch('error', message: 'Failed to communicate with ESP32. Check connection!');
            }
        } catch (\Exception $e) {
            $this->dispatch('error', message: 'Error: ' . $e->getMessage());
        }
    }
    
    private function getESP32Channel($dmxAddress)
    {
        // ESP32 Arduino code has 8 channels (1-8)
        // Each channel is RGB (3 DMX addresses)
        // DMX 1-3 = Channel 1
        // DMX 4-6 = Channel 2
        // DMX 7-9 = Channel 3
        // etc...
        
        return (int)ceil($dmxAddress / 3);
    }

    public function resetTest()
    {
        $this->testR = 0;
        $this->testG = 0;
        $this->testB = 0;
        $this->updatePreview();
    }
    
    public function saveColor()
    {
        $light = DmxLight::find($this->selectedLightId);
        if (!$light) {
            $this->dispatch('error', message: 'No channel selected!');
            return;
        }

        // Convert RGB to hex color
        $hexColor = sprintf("#%02x%02x%02x", $this->testR, $this->testG, $this->testB);
        
        $light->update(['saved_color' => $hexColor]);
        
        $this->dispatch('success', message: "Color saved for {$light->name}! ({$hexColor})");
        $this->loadLights();
    }
    
    public function loadSavedColor()
    {
        $light = DmxLight::find($this->selectedLightId);
        if (!$light || !$light->saved_color) {
            $this->dispatch('error', message: 'No saved color found!');
            return;
        }

        // Convert hex to RGB
        $hex = ltrim($light->saved_color, '#');
        $this->testR = hexdec(substr($hex, 0, 2));
        $this->testG = hexdec(substr($hex, 2, 2));
        $this->testB = hexdec(substr($hex, 4, 2));
        $this->updatePreview();
        
        $this->dispatch('success', message: "Loaded saved color: {$light->saved_color}");
    }
    
    public function applyStrobeEffect()
    {
        $light = DmxLight::find($this->selectedLightId);
        if (!$light) {
            $this->dispatch('error', message: 'No channel selected!');
            return;
        }

        try {
            // Apply brightness to RGB
            $brightnessMultiplier = $this->brightness / 100;
            $adjustedR = (int)($this->testR * $brightnessMultiplier);
            $adjustedG = (int)($this->testG * $brightnessMultiplier);
            $adjustedB = (int)($this->testB * $brightnessMultiplier);
            
            $espChannel = $this->getESP32Channel($light->dmx_start_address);
            
            // Log untuk debug
            \Log::info('🔥 STROBE EFFECT BACKEND TRIGGERED', [
                'channel' => $espChannel,
                'r' => $adjustedR,
                'g' => $adjustedG,
                'b' => $adjustedB,
                'speed' => $this->effectSpeed,
                'light_name' => $light->name,
            ]);
            
            $this->dispatch('success', message: "⚡ Strobe effect started! Speed: {$this->effectSpeed}/10");
            
            // Trigger strobe effect on frontend via JavaScript
            $this->dispatch('start-strobe-effect', 
                channel: $espChannel,
                r: $adjustedR,
                g: $adjustedG,
                b: $adjustedB,
                speed: $this->effectSpeed,
                lightName: $light->name
            );
            
        } catch (\Exception $e) {
            \Log::error('Strobe effect error: ' . $e->getMessage());
            $this->dispatch('error', message: 'Error: ' . $e->getMessage());
        }
    }
    
    public function stopEffect()
    {
        $this->dispatch('stop-strobe-effect');
        $this->dispatch('success', message: 'Effect stopped!');
    }

    private function suggestNextAddress()
    {
        $lastLight = DmxLight::orderBy('dmx_start_address', 'desc')->first();
        if (!$lastLight) {
            return 1;
        }
        return $lastLight->dmx_start_address + $lastLight->channel_count;
    }

    private function checkAddressOverlap()
    {
        $channelCount = $this->getChannelCount($this->led_type);
        $endAddress = $this->dmx_start_address + $channelCount - 1;

        $query = DmxLight::where(function ($q) use ($endAddress) {
            $q->whereBetween('dmx_start_address', [$this->dmx_start_address, $endAddress])
              ->orWhere(function ($q2) use ($endAddress) {
                  $q2->whereRaw('dmx_start_address + channel_count - 1 >= ?', [$this->dmx_start_address])
                     ->whereRaw('dmx_start_address + channel_count - 1 <= ?', [$endAddress]);
              });
        });

        if ($this->editingId) {
            $query->where('id', '!=', $this->editingId);
        }

        return $query->exists();
    }

    private function getChannelCount($ledType)
    {
        return 3; // Always RGB = 3 channels
    }

    public function getUsedChannelsProperty()
    {
        return $this->lights->sum('channel_count');
    }

    public function getAvailableChannelsProperty()
    {
        return $this->decoderChannels - $this->usedChannels;
    }
    
    // ========== SAVE EFFECT FEATURES ==========
    
    public function openSaveEffectModal()
    {
        \Log::info('openSaveEffectModal called', [
            'selectedLightId' => $this->selectedLightId,
            'testR' => $this->testR,
            'testG' => $this->testG,
            'testB' => $this->testB,
        ]);
        
        if (!$this->selectedLightId) {
            $this->dispatch('error', message: 'Pilih channel dulu!');
            return;
        }
        
        $this->effectName = '';
        $this->effectDescription = '';
        $this->showSaveEffectModal = true;
        
        \Log::info('Modal opened', ['showSaveEffectModal' => $this->showSaveEffectModal]);
    }
    
    public function closeSaveEffectModal()
    {
        $this->showSaveEffectModal = false;
        $this->reset(['effectName', 'effectDescription']);
    }
    
    public function saveEffect()
    {
        $this->validate([
            'effectName' => 'required|string|max:255',
        ]);
        
        if ($this->testR == 0 && $this->testG == 0 && $this->testB == 0) {
            $this->dispatch('error', message: 'Set warna RGB dulu sebelum save effect!');
            return;
        }
        
        SavedLightEffect::create([
            'name' => $this->effectName,
            'effect_type' => 'rgb',
            'rgb_r' => $this->testR,
            'rgb_g' => $this->testG,
            'rgb_b' => $this->testB,
            'description' => $this->effectDescription,
        ]);
        
        $this->dispatch('success', message: "Effect '{$this->effectName}' berhasil disimpan! Bisa dipake di Choreography Editor.");
        $this->closeSaveEffectModal();
    }
    
    public function deleteEffect($effectId)
    {
        $effect = SavedLightEffect::find($effectId);
        if ($effect) {
            $effectName = $effect->name;
            $effect->delete();
            $this->dispatch('success', message: "Effect '{$effectName}' berhasil dihapus!");
        }
    }

    public function render()
    {
        $savedEffects = SavedLightEffect::orderBy('created_at', 'desc')->get();
        
        return view('livewire.channel-configuration', [
            'savedEffects' => $savedEffects,
        ]);
    }
}

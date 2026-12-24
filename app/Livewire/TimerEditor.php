<?php

namespace App\Livewire;

use App\Models\ActivityLog;
use App\Models\SavedLightEffect;
use App\Models\Show;
use Livewire\Component;

class TimerEditor extends Component
{
    public $name = '';

    public $description = '';

    public $duration = 60; // Default 60 seconds (1 minute)

    public $loopCount = 0; // 0 = no loop, 1-999 = loop N times, -1 = forever

    public $keyframes = [];

    public $currentTime = 0;
    
    public $endTime = 0; // End time untuk pump duration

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
    
    public $effectDecoder = 1;
    
    public $effectChannel = 1;
    
    public $effectEndTime = 0; // End time untuk effect duration

    // Effect mapping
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
    
    // Update duration from user input
    public function updateDuration($duration)
    {
        $this->duration = (int) $duration;
        $this->dispatch('success', message: "Duration updated: {$duration} seconds");
    }
    
    public function removeKeyframe($index)
    {
        unset($this->keyframes[$index]);
        $this->keyframes = array_values($this->keyframes);
    }
    
    // Add effect keyframe with duration (start + end time)
    public function addEffectKeyframeWithDuration($effectId, $effectName, $startMs, $endMs, $speed = 50, $brightness = 100, $decoder = 1, $channel = 1, $rgbR = null, $rgbG = null, $rgbB = null)
    {
        // If no end time, just add single keyframe
        if (!$endMs || $endMs <= $startMs) {
            // Single keyframe without end
            $data = [
                'effect_id' => $effectId,
                'effect_name' => $effectName,
                'speed' => (int) $speed,
                'brightness' => (int) $brightness,
            ];
            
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
            
            usort($this->keyframes, fn ($a, $b) => $a['timestamp'] <=> $b['timestamp']);
            
            $startSec = floor($startMs / 1000);
            session()->flash('message', "✅ Effect '{$effectName}' added at {$startSec}s");
            return;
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
        session()->flash('message', "✅ Effect '{$effectName}' added! Start {$startSec}s, End {$endSec}s (duration: {$duration}s)");
    }
    
    // Add pump keyframe with duration
    public function addPumpKeyframeWithDuration($pumpName, $startMs, $endMs, $speed = 50, $decoder = 1, $channel = 1)
    {
        $decoderId = (int) $decoder;
        $channelId = (int) $channel;
        $pumpSpeed = (int) $speed;
        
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
                    $errorMsg = "❌ DMX CONFLICT! Pompa Decoder {$decoderId} Channel {$channelId} (DMX {$pumpDmxAddress}) BENTROK dengan LAMPU Decoder {$kf['decoder_id']} Channel {$kf['channel_id']} (DMX {$lampDmxStart}-{$lampDmxEnd})! Gunakan channel yang berbeda.";
                    session()->flash('error', $errorMsg);
                    $this->dispatch('show-error', message: $errorMsg);
                    return;
                }
            }
        }
        
        // ADD START keyframe (pump ON)
        $dataStart = [
            'pump_name' => $pumpName,
            'speed' => $pumpSpeed,
        ];
        
        $this->keyframes[] = [
            'timestamp' => (int) $startMs,
            'type' => 'pump',
            'data' => $dataStart,
            'decoder_id' => $decoderId,
            'channel_id' => $channelId,
        ];
        
        // ADD END keyframe (pump OFF) - only if endMs > startMs
        if ($endMs && $endMs > $startMs) {
            $dataEnd = [
                'pump_name' => $pumpName,
                'speed' => 0, // OFF
            ];
            
            $this->keyframes[] = [
                'timestamp' => (int) $endMs,
                'type' => 'pump',
                'data' => $dataEnd,
                'decoder_id' => $decoderId,
                'channel_id' => $channelId,
            ];
        }
        
        usort($this->keyframes, fn ($a, $b) => $a['timestamp'] <=> $b['timestamp']);
        
        $startSec = floor($startMs / 1000);
        $endSec = $endMs ? floor($endMs / 1000) : 'end';
        session()->flash('message', "✅ Pompa '{$pumpName}' added! D{$decoderId} Ch{$channelId}, {$startSec}s - {$endSec}s, Speed {$pumpSpeed}%");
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

    public function saveShow()
    {
        // Auto-generate name if empty
        if (empty($this->name)) {
            $this->name = 'Effect Show '.now()->format('Y-m-d H:i');
        }

        $this->validate([
            'name' => 'required|min:3',
            'duration' => 'required|integer|min:10|max:600', // 10 seconds to 10 minutes
            'loopCount' => 'required|integer|min:-1|max:999', // -1 = forever, 0 = no loop, 1-999 = N times
        ]);

        $show = Show::create([
            'name' => $this->name,
            'description' => $this->description,
            'audio_file' => null, // No audio for timer shows
            'thumbnail' => null,
            'duration' => $this->duration,
            'loop_count' => $this->loopCount, // NEW: Save loop count
            'source' => 'effect-tester', // CHANGED: Save to Show Decoder Config
            'show_type' => 'timer', // NEW: Set show type
        ]);

        foreach ($this->keyframes as $keyframe) {
            $show->keyframes()->create($keyframe);
        }

        ActivityLog::create([
            'action' => 'Create Effect Show (No Audio)',
            'description' => "Created effect show (no audio): {$this->name} ({$this->duration} seconds)",
            'ip_address' => request()->ip(),
        ]);

        session()->flash('message', 'Effect show created successfully!');

        return redirect('/show-decoder-config'); // CHANGED: Redirect to Show Decoder Config
    }

    public function render()
    {
        $savedEffects = SavedLightEffect::orderBy('created_at', 'desc')->get();
        
        // Get decoders and channels from database
        $decoders = \App\Models\Decoder::with('channels')->orderBy('id')->get();
        
        return view('livewire.timer-editor', [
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

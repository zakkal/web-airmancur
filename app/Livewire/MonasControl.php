<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MonasControl extends Component
{
    public $esp32Ip = '192.168.4.1';
    
    // Show Status
    public $isPlaying = false;
    public $timeElapsed = '0:00';
    public $currentStep = 0;
    public $totalSteps = 637;
    public $progress = 0;
    public $volume = 25;
    public $currentShow = 0; // 0=stopped, 1=show1, 2=show2
    
    // Audio files
    public $audioFile = 'audio/TANAH AIRKU.m4a';
    public $audio2File = 'audio/BUNGONG JEUMPA.mp3';
    public $audio3File = 'audio/RASA SAYANGE.mp3';
    public $audio4File = 'audio/ANGING MAMIRI.mp3';
    public $audio5File = 'audio/KERONCONG KEMAYORAN.mp3';
    public $audio6File = 'audio/JANGER BALI.mp3';
    
    // Sequence Control
    public $isSequencePlaying = false;
    public $sequenceState = 'idle'; // idle, show1, pause, show2
    public $pauseRemaining = 0;
    
    // Connection status
    public $isConnected = false;
    public $lastUpdate = null;
    
    // Statistics
    public $decoderCount = 9;
    public $channelCount = 270;
    public $patternCount = 11;
    public $duration = '3:11 + 3:09 + 2:45';
    
    protected $listeners = ['refreshStatus'];
    
    public function mount()
    {
        // Check ESP32 IP from env or use default
        $this->esp32Ip = env('ESP32_IP', '192.168.43.51');  // ← FIXED: User's actual IP
        $this->checkConnection();
        $this->getStatus();
        
        // TEMPORARY FIX: Force connected for testing
        $this->isConnected = true;
        Log::info('MONAS Control mounted', [
            'esp32_ip' => $this->esp32Ip,
            'is_connected' => $this->isConnected
        ]);
    }
    
    public function checkConnection()
    {
        try {
            // Increase timeout and add retry logic
            $response = Http::timeout(3)
                ->retry(2, 100) // Retry 2 times with 100ms delay
                ->get("http://{$this->esp32Ip}/status");
            
            $this->isConnected = $response->successful();
            
            if ($this->isConnected) {
                $this->lastUpdate = now();
                Log::info('ESP32 connected successfully', ['ip' => $this->esp32Ip]);
            } else {
                Log::warning('ESP32 connection failed - unsuccessful response', [
                    'ip' => $this->esp32Ip,
                    'status' => $response->status()
                ]);
            }
        } catch (\Exception $e) {
            $this->isConnected = false;
            Log::warning('ESP32 connection check failed', [
                'ip' => $this->esp32Ip, 
                'error' => $e->getMessage()
            ]);
        }
        
        // FORCE TRUE for debugging if needed
        // Uncomment line below to force enable buttons
        // $this->isConnected = true;
    }
    
    public function getStatus()
    {
        if (!$this->isConnected) {
            return;
        }
        
        try {
            $response = Http::timeout(2)->get("http://{$this->esp32Ip}/status");
            
            if ($response->successful()) {
                $data = $response->json();
                
                $this->isPlaying = $data['playing'] ?? false;
                $this->currentShow = $data['show'] ?? 0;
                $this->timeElapsed = $data['time'] ?? '0:00';
                $this->currentStep = $data['step'] ?? 0;
                $this->progress = $data['progress'] ?? 0;
                $this->lastUpdate = now();
            }
        } catch (\Exception $e) {
            $this->isConnected = false;
            Log::error('Failed to get ESP32 status', ['error' => $e->getMessage()]);
        }
    }
    
    public function startShow()
    {
        try {
            $response = Http::timeout(5)->get("http://{$this->esp32Ip}/start1");
            
            if ($response->successful()) {
                $this->isPlaying = true;
                $this->currentShow = 1;
                session()->flash('success', 'Show 1 started!');
                $this->dispatch('show1-started');
            } else {
                session()->flash('error', 'Failed to start show. Response: ' . $response->status());
            }
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to connect to ESP32: ' . $e->getMessage());
            $this->isConnected = false;
            Log::error('Failed to start show', ['error' => $e->getMessage()]);
        }
        
        $this->getStatus();
    }
    
    public function startShow1()
    {
        $this->startShow(); // Show 1 is default
    }
    
    public function startShow2()
    {
        try {
            $response = Http::timeout(5)->get("http://{$this->esp32Ip}/start2");
            
            if ($response->successful()) {
                $this->isPlaying = true;
                $this->currentShow = 2;
                session()->flash('success', 'Show 2 started!');
                $this->dispatch('show2-started');
            } else {
                session()->flash('error', 'Failed to start Show 2. Response: ' . $response->status());
            }
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to connect to ESP32: ' . $e->getMessage());
            $this->isConnected = false;
            Log::error('Failed to start Show 2', ['error' => $e->getMessage()]);
        }
        
        $this->getStatus();
    }
    
    public function startShow3()
    {
        try {
            $response = Http::timeout(5)->get("http://{$this->esp32Ip}/start3");
            
            if ($response->successful()) {
                $this->isPlaying = true;
                $this->currentShow = 3;
                session()->flash('success', 'Show 3 started!');
                $this->dispatch('show3-started');
            } else {
                session()->flash('error', 'Failed to start Show 3. Response: ' . $response->status());
            }
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to connect to ESP32: ' . $e->getMessage());
            $this->isConnected = false;
            Log::error('Failed to start Show 3', ['error' => $e->getMessage()]);
        }
        
        $this->getStatus();
    }
    
    public function startShow4()
    {
        try {
            $response = Http::timeout(5)->get("http://{$this->esp32Ip}/start4");
            
            if ($response->successful()) {
                $this->isPlaying = true;
                $this->currentShow = 4;
                session()->flash('success', 'Show 4 started!');
                $this->dispatch('show4-started');
            } else {
                session()->flash('error', 'Failed to start Show 4. Response: ' . $response->status());
            }
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to connect to ESP32: ' . $e->getMessage());
            $this->isConnected = false;
            Log::error('Failed to start Show 4', ['error' => $e->getMessage()]);
        }
        
        $this->getStatus();
    }
    
    public function startShow5()
    {
        try {
            $response = Http::timeout(5)->get("http://{$this->esp32Ip}/start5");
            
            if ($response->successful()) {
                $this->isPlaying = true;
                $this->currentShow = 5;
                session()->flash('success', 'Show 5 started!');
                $this->dispatch('show5-started');
            } else {
                session()->flash('error', 'Failed to start Show 5. Response: ' . $response->status());
            }
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to connect to ESP32: ' . $e->getMessage());
            $this->isConnected = false;
            Log::error('Failed to start Show 5', ['error' => $e->getMessage()]);
        }
        
        $this->getStatus();
    }
    
    public function startShow6()
    {
        try {
            $response = Http::timeout(5)->get("http://{$this->esp32Ip}/start6");
            
            if ($response->successful()) {
                $this->isPlaying = true;
                $this->currentShow = 6;
                session()->flash('success', 'Show 6 started!');
                $this->dispatch('show6-started');
            } else {
                session()->flash('error', 'Failed to start Show 6. Response: ' . $response->status());
            }
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to connect to ESP32: ' . $e->getMessage());
            $this->isConnected = false;
            Log::error('Failed to start Show 6', ['error' => $e->getMessage()]);
        }
        
        $this->getStatus();
    }
    
    public function startSequence()
    {
        if ($this->isSequencePlaying) {
            session()->flash('warning', 'Sequence already playing!');
            return;
        }
        
        $this->isSequencePlaying = true;
        $this->sequenceState = 'show1';
        
        // Start Show 1
        $this->startShow1();
        
        session()->flash('success', 'Auto-sequence started: Show 1 → Show 2 → Show 3 → Show 4 → Show 5 → Show 6 (3s pause between shows)');
        Log::info('MONAS 6-Show Sequence started');
    }
    
    public function checkSequenceProgress()
    {
        if (!$this->isSequencePlaying) {
            return;
        }
        
        // Get current status
        $this->getStatus();
        
        // State machine for 6-show sequence
        if ($this->sequenceState === 'show1' && !$this->isPlaying && $this->currentShow === 0) {
            // Show 1 finished, start pause
            $this->sequenceState = 'pause1';
            $this->pauseRemaining = 3;
            Log::info('Show 1 completed, starting 3-second pause');
        }
        
        if ($this->sequenceState === 'pause1') {
            $this->pauseRemaining--;
            
            if ($this->pauseRemaining <= 0) {
                // Pause finished, start Show 2
                $this->sequenceState = 'show2';
                $this->startShow2();
                Log::info('Pause 1 completed, starting Show 2');
            }
        }
        
        if ($this->sequenceState === 'show2' && !$this->isPlaying && $this->currentShow === 0) {
            // Show 2 finished, start second pause
            $this->sequenceState = 'pause2';
            $this->pauseRemaining = 3;
            Log::info('Show 2 completed, starting 3-second pause');
        }
        
        if ($this->sequenceState === 'pause2') {
            $this->pauseRemaining--;
            
            if ($this->pauseRemaining <= 0) {
                // Pause finished, start Show 3
                $this->sequenceState = 'show3';
                $this->startShow3();
                Log::info('Pause 2 completed, starting Show 3');
            }
        }
        
        if ($this->sequenceState === 'show3' && !$this->isPlaying && $this->currentShow === 0) {
            // Show 3 finished, start third pause
            $this->sequenceState = 'pause3';
            $this->pauseRemaining = 3;
            Log::info('Show 3 completed, starting 3-second pause');
        }
        
        if ($this->sequenceState === 'pause3') {
            $this->pauseRemaining--;
            
            if ($this->pauseRemaining <= 0) {
                // Pause finished, start Show 4
                $this->sequenceState = 'show4';
                $this->startShow4();
                Log::info('Pause 3 completed, starting Show 4');
            }
        }
        
        if ($this->sequenceState === 'show4' && !$this->isPlaying && $this->currentShow === 0) {
            // Show 4 finished, start fourth pause
            $this->sequenceState = 'pause4';
            $this->pauseRemaining = 3;
            Log::info('Show 4 completed, starting 3-second pause');
        }
        
        if ($this->sequenceState === 'pause4') {
            $this->pauseRemaining--;
            
            if ($this->pauseRemaining <= 0) {
                // Pause finished, start Show 5
                $this->sequenceState = 'show5';
                $this->startShow5();
                Log::info('Pause 4 completed, starting Show 5');
            }
        }
        
        if ($this->sequenceState === 'show5' && !$this->isPlaying && $this->currentShow === 0) {
            // Show 5 finished, start fifth pause
            $this->sequenceState = 'pause5';
            $this->pauseRemaining = 3;
            Log::info('Show 5 completed, starting 3-second pause');
        }
        
        if ($this->sequenceState === 'pause5') {
            $this->pauseRemaining--;
            
            if ($this->pauseRemaining <= 0) {
                // Pause finished, start Show 6
                $this->sequenceState = 'show6';
                $this->startShow6();
                Log::info('Pause 5 completed, starting Show 6');
            }
        }
        
        if ($this->sequenceState === 'show6' && !$this->isPlaying && $this->currentShow === 0) {
            // Show 6 finished, sequence complete
            $this->isSequencePlaying = false;
            $this->sequenceState = 'idle';
            $this->pauseRemaining = 0;
            session()->flash('success', '✅ Auto-sequence completed! All 6 shows played.');
            Log::info('MONAS 6-Show Sequence completed');
        }
    }
    
    public function stopShow()
    {
        try {
            $response = Http::timeout(5)->get("http://{$this->esp32Ip}/stop");
            
            if ($response->successful()) {
                $this->isPlaying = false;
                $this->currentShow = 0;
                $this->progress = 0;
                $this->timeElapsed = '0:00';
                $this->currentStep = 0;
                
                // Stop sequence if running
                if ($this->isSequencePlaying) {
                    $this->isSequencePlaying = false;
                    $this->sequenceState = 'idle';
                    $this->pauseRemaining = 0;
                    session()->flash('success', 'Sequence stopped!');
                } else {
                    session()->flash('success', 'Show stopped!');
                }
                
                $this->dispatch('show-stopped');
            } else {
                session()->flash('error', 'Failed to stop show. Response: ' . $response->status());
            }
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to connect to ESP32: ' . $e->getMessage());
            $this->isConnected = false;
            Log::error('Failed to stop show', ['error' => $e->getMessage()]);
        }
        
        $this->getStatus();
    }
    
    public function volumeUp()
    {
        if ($this->volume < 30) {
            try {
                $response = Http::timeout(5)->get("http://{$this->esp32Ip}/vol+");
                
                if ($response->successful()) {
                    $this->volume++;
                    session()->flash('success', "Volume increased to {$this->volume}");
                }
            } catch (\Exception $e) {
                session()->flash('error', 'Failed to increase volume: ' . $e->getMessage());
                Log::error('Failed to increase volume', ['error' => $e->getMessage()]);
            }
        } else {
            session()->flash('warning', 'Volume is already at maximum (30)');
        }
    }
    
    public function volumeDown()
    {
        if ($this->volume > 0) {
            try {
                $response = Http::timeout(5)->get("http://{$this->esp32Ip}/vol-");
                
                if ($response->successful()) {
                    $this->volume--;
                    session()->flash('success', "Volume decreased to {$this->volume}");
                }
            } catch (\Exception $e) {
                session()->flash('error', 'Failed to decrease volume: ' . $e->getMessage());
                Log::error('Failed to decrease volume', ['error' => $e->getMessage()]);
            }
        } else {
            session()->flash('warning', 'Volume is already at minimum (0)');
        }
    }
    
    public function refreshStatus()
    {
        $this->checkConnection();
        $this->getStatus();
    }
    
    public function render()
    {
        return view('livewire.monas-control-v2');
    }
}

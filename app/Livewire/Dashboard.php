<?php

namespace App\Livewire;

use App\Models\ActivityLog;
use App\Models\LedState;
use App\Models\PowerLog;
use App\Models\PumpState;
use App\Models\ShowSchedule;
use App\Services\Esp32Service;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;

class Dashboard extends Component
{
    public $ledState;
    public $pumpStates;
    public $powerLogs;
    public $activityLogs;
    public $upcomingSchedules;
    public $esp32Status;
    public $isConnected = false;

    public function mount()
    {
        // Load data immediately - NO LAZY LOADING
        $this->loadData();
    }
    
    public function loadData()
    {
        // Load essential data first (fast queries)
        $this->ledState = LedState::first();
        
        if (!$this->ledState) {
            $this->ledState = LedState::create([
                'red' => 0,
                'green' => 0,
                'blue' => 0,
                'brightness' => 100,
                'is_on' => false,
            ]);
        }

        $this->pumpStates = PumpState::all();
        
        if ($this->pumpStates->isEmpty()) {
            for ($i = 1; $i <= 3; $i++) {
                PumpState::create(['pump_number' => $i, 'speed' => 0, 'is_on' => false]);
            }
            $this->pumpStates = PumpState::all();
        }
        
        // Load secondary data - OPTIMIZED
        $this->powerLogs = PowerLog::latest()->limit(10)->get();
        $this->activityLogs = ActivityLog::latest()->limit(5)->get();
        $this->upcomingSchedules = ShowSchedule::with('show:id,name')
            ->where('status', 'pending')
            ->where('scheduled_at', '>=', now())
            ->latest('scheduled_at')
            ->limit(3)
            ->get();

        // ESP32 status check (optional, can be disabled for speed)
        $this->isConnected = false;
        $this->esp32Status = 'Checking...';
    }

    public function refreshStatus()
    {
        // Clear ESP32 cache on manual refresh
        Cache::forget('esp32_connection_status');
        $this->loadData();
    }

    public function render()
    {
        return view('livewire.dashboard');
    }
}

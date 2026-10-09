<?php

namespace App\Livewire;

use App\Models\ActivityLog;
use App\Models\PowerLog;
use App\Models\Show;
use App\Models\ShowKeyframe;
use App\Services\Esp32Service;
use Livewire\Component;

class Settings extends Component
{
    public $esp32Ip = '';

    public $esp32Timeout = 3;

    public $testConnectionResult = null;

    public function mount()
    {
        $this->esp32Ip = config('esp32.ip', '192.168.1.100');
        $this->esp32Timeout = config('esp32.timeout', 3);
    }

    public function testConnection()
    {
        $esp32Service = app(Esp32Service::class);
        $esp32Service->setIpAddress($this->esp32Ip);

        $status = $esp32Service->getStatus();

        if ($status) {
            $this->testConnectionResult = 'success';
            ActivityLog::create([
                'action' => 'ESP32 Test',
                'description' => "Connection test to {$this->esp32Ip} successful",
                'ip_address' => request()->ip(),
            ]);
        } else {
            $this->testConnectionResult = 'failed';
            ActivityLog::create([
                'action' => 'ESP32 Test',
                'description' => "Connection test to {$this->esp32Ip} failed",
                'ip_address' => request()->ip(),
            ]);
        }
    }

    public function saveSettings()
    {
        $envPath = base_path('.env');
        $envContent = file_get_contents($envPath);

        $envContent = preg_replace(
            '/ESP32_IP=.*/',
            'ESP32_IP='.$this->esp32Ip,
            $envContent
        );

        if (! str_contains($envContent, 'ESP32_IP=')) {
            $envContent .= "\nESP32_IP=".$this->esp32Ip;
        }

        file_put_contents($envPath, $envContent);

        ActivityLog::create([
            'action' => 'Settings Update',
            'description' => "Updated ESP32 IP to {$this->esp32Ip}",
            'ip_address' => request()->ip(),
        ]);

        session()->flash('message', 'Settings saved successfully!');
    }

    public function backupDatabase()
    {
        $backupPath = storage_path('backups');
        if (! file_exists($backupPath)) {
            mkdir($backupPath, 0755, true);
        }

        $filename = 'backup_'.date('Y-m-d_His').'.sql';
        $filepath = $backupPath.'/'.$filename;

        $dbPath = database_path('database.sqlite');
        copy($dbPath, str_replace('.sql', '.sqlite', $filepath));

        ActivityLog::create([
            'action' => 'Database Backup',
            'description' => "Database backed up to {$filename}",
            'ip_address' => request()->ip(),
        ]);

        session()->flash('message', "Database backed up successfully: {$filename}");
    }

    public function clearLogs()
    {
        ActivityLog::truncate();

        ActivityLog::create([
            'action' => 'Clear Logs',
            'description' => 'All activity logs cleared',
            'ip_address' => request()->ip(),
        ]);

        session()->flash('message', 'Activity logs cleared successfully!');
    }

    public function render()
    {
        return view('livewire.settings', [
            'totalShows' => Show::count(),
            'totalLogs' => ActivityLog::count(),
            'totalKeyframes' => ShowKeyframe::count(),
            'totalPowerLogs' => PowerLog::count(),
        ]);
    }
}

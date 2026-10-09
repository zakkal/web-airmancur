<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\ColorPreset;
use App\Models\LedState;
use App\Models\PowerLog;
use App\Models\PumpState;
use App\Models\Show;
use App\Models\ShowKeyframe;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create initial LED state
        LedState::create([
            'red' => 0,
            'green' => 0,
            'blue' => 0,
            'brightness' => 100,
            'is_on' => false,
        ]);

        // Create pump states
        for ($i = 1; $i <= 3; $i++) {
            PumpState::create([
                'pump_number' => $i,
                'speed' => 0,
                'is_on' => false,
            ]);
        }

        // Create color presets
        $presets = [
            ['name' => 'Red', 'red' => 255, 'green' => 0, 'blue' => 0],
            ['name' => 'Green', 'red' => 0, 'green' => 255, 'blue' => 0],
            ['name' => 'Blue', 'red' => 0, 'green' => 0, 'blue' => 255],
            ['name' => 'Yellow', 'red' => 255, 'green' => 255, 'blue' => 0],
            ['name' => 'Magenta', 'red' => 255, 'green' => 0, 'blue' => 255],
            ['name' => 'Cyan', 'red' => 0, 'green' => 255, 'blue' => 255],
            ['name' => 'Orange', 'red' => 255, 'green' => 165, 'blue' => 0],
            ['name' => 'Purple', 'red' => 128, 'green' => 0, 'blue' => 128],
            ['name' => 'White', 'red' => 255, 'green' => 255, 'blue' => 255],
        ];

        foreach ($presets as $preset) {
            ColorPreset::create($preset);
        }

        // Create sample power logs
        for ($i = 0; $i < 20; $i++) {
            PowerLog::create([
                'voltage' => rand(220, 240),
                'current' => rand(10, 50) / 10,
                'power_watts' => rand(50, 200),
                'created_at' => now()->subMinutes($i * 5),
            ]);
        }

        // Create sample shows with keyframes
        $shows = [
            [
                'name' => 'Rainbow Dance',
                'description' => 'A vibrant rainbow color sequence synchronized with upbeat music',
                'duration' => 180,
                'keyframes' => [
                    ['timestamp' => 0, 'type' => 'led', 'data' => ['red' => 255, 'green' => 0, 'blue' => 0]],
                    ['timestamp' => 0, 'type' => 'pump', 'data' => ['pump_id' => 1, 'speed' => 60]],
                    ['timestamp' => 30000, 'type' => 'led', 'data' => ['red' => 255, 'green' => 165, 'blue' => 0]],
                    ['timestamp' => 60000, 'type' => 'led', 'data' => ['red' => 255, 'green' => 255, 'blue' => 0]],
                    ['timestamp' => 60000, 'type' => 'pump', 'data' => ['pump_id' => 1, 'speed' => 80]],
                    ['timestamp' => 90000, 'type' => 'led', 'data' => ['red' => 0, 'green' => 255, 'blue' => 0]],
                    ['timestamp' => 120000, 'type' => 'led', 'data' => ['red' => 0, 'green' => 0, 'blue' => 255]],
                    ['timestamp' => 150000, 'type' => 'led', 'data' => ['red' => 128, 'green' => 0, 'blue' => 128]],
                    ['timestamp' => 150000, 'type' => 'pump', 'data' => ['pump_id' => 1, 'speed' => 100]],
                ],
            ],
            [
                'name' => 'Ocean Waves',
                'description' => 'Calm blue and cyan waves with gentle pump movements',
                'duration' => 240,
                'keyframes' => [
                    ['timestamp' => 0, 'type' => 'led', 'data' => ['red' => 0, 'green' => 100, 'blue' => 200]],
                    ['timestamp' => 0, 'type' => 'pump', 'data' => ['pump_id' => 1, 'speed' => 30]],
                    ['timestamp' => 40000, 'type' => 'led', 'data' => ['red' => 0, 'green' => 150, 'blue' => 255]],
                    ['timestamp' => 40000, 'type' => 'pump', 'data' => ['pump_id' => 1, 'speed' => 50]],
                    ['timestamp' => 80000, 'type' => 'led', 'data' => ['red' => 0, 'green' => 255, 'blue' => 255]],
                    ['timestamp' => 120000, 'type' => 'pump', 'data' => ['pump_id' => 1, 'speed' => 40]],
                    ['timestamp' => 160000, 'type' => 'led', 'data' => ['red' => 0, 'green' => 200, 'blue' => 230]],
                    ['timestamp' => 200000, 'type' => 'pump', 'data' => ['pump_id' => 1, 'speed' => 35]],
                ],
            ],
            [
                'name' => 'Fire Storm',
                'description' => 'Intense red, orange, and yellow flames with powerful pumps',
                'duration' => 150,
                'keyframes' => [
                    ['timestamp' => 0, 'type' => 'led', 'data' => ['red' => 255, 'green' => 0, 'blue' => 0]],
                    ['timestamp' => 0, 'type' => 'pump', 'data' => ['pump_id' => 1, 'speed' => 90]],
                    ['timestamp' => 0, 'type' => 'pump', 'data' => ['pump_id' => 2, 'speed' => 85]],
                    ['timestamp' => 25000, 'type' => 'led', 'data' => ['red' => 255, 'green' => 50, 'blue' => 0]],
                    ['timestamp' => 25000, 'type' => 'pump', 'data' => ['pump_id' => 1, 'speed' => 100]],
                    ['timestamp' => 50000, 'type' => 'led', 'data' => ['red' => 255, 'green' => 100, 'blue' => 0]],
                    ['timestamp' => 75000, 'type' => 'led', 'data' => ['red' => 255, 'green' => 165, 'blue' => 0]],
                    ['timestamp' => 75000, 'type' => 'pump', 'data' => ['pump_id' => 2, 'speed' => 100]],
                    ['timestamp' => 100000, 'type' => 'led', 'data' => ['red' => 255, 'green' => 200, 'blue' => 0]],
                    ['timestamp' => 125000, 'type' => 'led', 'data' => ['red' => 255, 'green' => 0, 'blue' => 0]],
                ],
            ],
        ];

        foreach ($shows as $showData) {
            $keyframes = $showData['keyframes'];
            unset($showData['keyframes']);

            $show = Show::create($showData);

            foreach ($keyframes as $keyframe) {
                ShowKeyframe::create([
                    'show_id' => $show->id,
                    'timestamp' => $keyframe['timestamp'],
                    'type' => $keyframe['type'],
                    'data' => $keyframe['data'],
                ]);
            }

            ActivityLog::create([
                'action' => 'Seed Show',
                'description' => "Created sample show: {$showData['name']}",
                'ip_address' => '127.0.0.1',
            ]);
        }
    }
}

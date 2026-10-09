<?php
// Quick test to verify the fix works

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== TESTING DATABASE SPEED ===\n\n";

// Test 1: LED State (Dashboard query)
$start = microtime(true);
$ledState = \App\Models\LedState::first();
$time1 = round((microtime(true) - $start) * 1000, 2);
echo "✓ LED State query: {$time1}ms\n";

// Test 2: Pump States (Dashboard query)
$start = microtime(true);
$pumpStates = \App\Models\PumpState::all();
$time2 = round((microtime(true) - $start) * 1000, 2);
echo "✓ Pump States query: {$time2}ms\n";

// Test 3: Shows with counter (ShowManager query)
$start = microtime(true);
$shows = \App\Models\Show::select('id', 'name', 'description', 'audio_file', 'thumbnail', 'duration', 'created_at')
    ->withCount(['schedules' => function ($query) {
        $query->where('status', 'pending');
    }])
    ->orderBy('created_at', 'desc')
    ->limit(50)
    ->get();
$time3 = round((microtime(true) - $start) * 1000, 2);
echo "✓ Shows with counter query: {$time3}ms\n";

// Test 4: Activity Logs (Dashboard query)
$start = microtime(true);
$logs = \App\Models\ActivityLog::select('action', 'description', 'created_at')
    ->orderBy('created_at', 'desc')
    ->limit(5)
    ->get();
$time4 = round((microtime(true) - $start) * 1000, 2);
echo "✓ Activity Logs query: {$time4}ms\n";

// Test 5: Schedule creation (the slow button) - only if shows exist
$firstShow = \App\Models\Show::first();
$time5 = 0;
if ($firstShow) {
    $start = microtime(true);
    $schedule = \App\Models\ShowSchedule::create([
        'show_id' => $firstShow->id,
        'scheduled_at' => now()->addMinutes(10),
        'status' => 'pending',
    ]);
    $time5 = round((microtime(true) - $start) * 1000, 2);
    echo "✓ Schedule creation: {$time5}ms\n";
    
    // Clean up test schedule
    $schedule->delete();
} else {
    echo "⊘ No shows found, skipping schedule test\n";
}

$total = $time1 + $time2 + $time3 + $time4 + $time5;
echo "\n=== TOTAL TIME: {$total}ms ===\n";

if ($total < 200) {
    echo "✓ EXCELLENT! Database is FAST!\n";
} elseif ($total < 500) {
    echo "✓ GOOD! Database is working well.\n";
} else {
    echo "✗ SLOW! Database needs optimization.\n";
}

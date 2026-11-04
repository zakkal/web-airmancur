<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$schedules = App\Models\ShowSchedule::with('show')
    ->where('status', 'pending')
    ->orWhere('status', 'completed')
    ->orderBy('scheduled_at', 'desc')
    ->limit(5)
    ->get();

echo "=== RECENT SCHEDULES ===\n\n";
foreach ($schedules as $sched) {
    echo "Schedule ID: {$sched->id}\n";
    echo "Show ID: {$sched->show_id}\n";
    echo "Show Name: {$sched->show->name}\n";
    echo "Audio File: {$sched->show->audio_file}\n";
    echo "Scheduled At: {$sched->scheduled_at}\n";
    echo "Status: {$sched->status}\n";
    echo "---\n\n";
}

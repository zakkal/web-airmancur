<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$schedule = App\Models\ShowSchedule::find(85);

if ($schedule) {
    echo "Schedule ID: {$schedule->id}\n";
    echo "Show ID: {$schedule->show_id}\n";
    echo "Show Name: {$schedule->show->name}\n";
    echo "Audio File: " . ($schedule->show->audio_file ?: 'NULL/EMPTY') . "\n";
    echo "Status: {$schedule->status}\n";
} else {
    echo "Schedule 85 not found\n";
}

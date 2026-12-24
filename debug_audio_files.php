<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== DEBUG AUDIO FILES ===\n\n";

// 1. Check shows in database
echo "1. SHOWS IN DATABASE:\n";
echo "---------------------\n";
$shows = App\Models\Show::all();
foreach ($shows as $show) {
    echo "Show ID: {$show->id}\n";
    echo "  Name: {$show->name}\n";
    echo "  Audio File (DB): {$show->audio_file}\n";
    echo "  Duration: {$show->duration}s\n";
    echo "  Created: {$show->created_at}\n";
    echo "\n";
}

// 2. Check scheduled shows
echo "\n2. SCHEDULED SHOWS:\n";
echo "-------------------\n";
$schedules = App\Models\ShowSchedule::with('show')->get();
foreach ($schedules as $schedule) {
    echo "Schedule ID: {$schedule->id}\n";
    echo "  Show: {$schedule->show->name}\n";
    echo "  Audio File: {$schedule->show->audio_file}\n";
    echo "  Scheduled At: {$schedule->scheduled_at}\n";
    echo "  Status: {$schedule->status}\n";
    echo "\n";
}

// 3. Check audio files in storage
echo "\n3. AUDIO FILES IN STORAGE:\n";
echo "-------------------------\n";

$audioPath1 = storage_path('app/public/audio');
$audioPath2 = storage_path('app/audio');
$audioPath3 = public_path('storage/audio');

echo "Path 1: {$audioPath1}\n";
if (is_dir($audioPath1)) {
    echo "  EXISTS: YES\n";
    $files = scandir($audioPath1);
    $audioFiles = array_filter($files, fn($f) => !in_array($f, ['.', '..']));
    echo "  Files found: " . count($audioFiles) . "\n";
    foreach ($audioFiles as $file) {
        $fullPath = $audioPath1 . DIRECTORY_SEPARATOR . $file;
        $size = filesize($fullPath);
        $sizeMB = round($size / 1024 / 1024, 2);
        echo "    - {$file} ({$sizeMB} MB)\n";
    }
} else {
    echo "  EXISTS: NO\n";
}

echo "\nPath 2: {$audioPath2}\n";
if (is_dir($audioPath2)) {
    echo "  EXISTS: YES\n";
    $files = scandir($audioPath2);
    $audioFiles = array_filter($files, fn($f) => !in_array($f, ['.', '..']));
    echo "  Files found: " . count($audioFiles) . "\n";
    foreach ($audioFiles as $file) {
        $fullPath = $audioPath2 . DIRECTORY_SEPARATOR . $file;
        $size = filesize($fullPath);
        $sizeMB = round($size / 1024 / 1024, 2);
        echo "    - {$file} ({$sizeMB} MB)\n";
    }
} else {
    echo "  EXISTS: NO\n";
}

echo "\nPath 3: {$audioPath3}\n";
if (is_dir($audioPath3)) {
    echo "  EXISTS: YES\n";
    $files = scandir($audioPath3);
    $audioFiles = array_filter($files, fn($f) => !in_array($f, ['.', '..']));
    echo "  Files found: " . count($audioFiles) . "\n";
    foreach ($audioFiles as $file) {
        $fullPath = $audioPath3 . DIRECTORY_SEPARATOR . $file;
        $size = filesize($fullPath);
        $sizeMB = round($size / 1024 / 1024, 2);
        echo "    - {$file} ({$sizeMB} MB)\n";
    }
} else {
    echo "  EXISTS: NO\n";
}

// 4. Check symlink
echo "\n4. STORAGE SYMLINK:\n";
echo "-------------------\n";
$publicStorageLink = public_path('storage');
echo "Link: {$publicStorageLink}\n";
if (is_link($publicStorageLink)) {
    echo "  Is Symlink: YES\n";
    echo "  Target: " . readlink($publicStorageLink) . "\n";
} elseif (is_dir($publicStorageLink)) {
    echo "  Is Directory: YES (not a symlink)\n";
} else {
    echo "  EXISTS: NO\n";
}

echo "\n=== END DEBUG ===\n";

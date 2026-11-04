<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$show = App\Models\Show::find(11);

echo "=== SHOW ID 11 AUDIO URL TEST ===\n\n";
echo "Database Path: {$show->audio_file}\n";
echo "Storage URL: " . \Storage::url($show->audio_file) . "\n";
echo "Asset URL: " . asset('storage/' . $show->audio_file) . "\n";

$fullPath = storage_path('app/public/' . $show->audio_file);
echo "\nFull Path: {$fullPath}\n";
echo "File Exists: " . (file_exists($fullPath) ? 'YES ✅' : 'NO ❌') . "\n";

if (file_exists($fullPath)) {
    echo "File Size: " . filesize($fullPath) . " bytes\n";
}

// Test different URL formats
echo "\n=== URL FORMATS ===\n";
echo "1. /storage/audio/1793505469_6ae6b8bd49b30.mp3\n";
echo "2. http://127.0.0.1:8000/storage/audio/1793505469_6ae6b8bd49b30.mp3\n";
echo "3. " . asset('storage/audio/1793505469_6ae6b8bd49b30.mp3') . "\n";

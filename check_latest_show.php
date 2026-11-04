<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$show = App\Models\Show::latest()->first();

echo "=== LATEST SHOW ===\n";
echo "ID: {$show->id}\n";
echo "Name: {$show->name}\n";
echo "Audio File: " . ($show->audio_file ?: 'NULL') . "\n";
echo "Duration: {$show->duration}s\n";
echo "Created: {$show->created_at}\n\n";

if ($show->audio_file) {
    $fullPath = storage_path('app/public/' . $show->audio_file);
    echo "Full Path: {$fullPath}\n";
    echo "File Exists: " . (file_exists($fullPath) ? 'YES ✅' : 'NO ❌') . "\n";
    
    if (file_exists($fullPath)) {
        echo "File Size: " . filesize($fullPath) . " bytes\n";
    }
}

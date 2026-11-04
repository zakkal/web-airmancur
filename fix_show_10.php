<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$show = App\Models\Show::find(10);

if ($show) {
    $oldPath = $show->audio_file;
    echo "Old path: {$oldPath}\n";
    
    // Check if file exists with audio/ prefix
    $newPath = 'audio/' . basename($oldPath);
    $fullPath = storage_path('app/public/' . $newPath);
    
    if (file_exists($fullPath)) {
        echo "File exists at: {$fullPath}\n";
        $show->audio_file = $newPath;
        $show->save();
        echo "✅ FIXED! New path: {$newPath}\n";
        echo "Storage URL: " . \Storage::url($newPath) . "\n";
    } else {
        echo "❌ File not found at: {$fullPath}\n";
        
        // Try without audio/ prefix
        $altPath = storage_path('app/public/' . $oldPath);
        if (file_exists($altPath)) {
            echo "Found at: {$altPath}\n";
            echo "No change needed - path is correct\n";
        } else {
            echo "❌ File not found anywhere!\n";
        }
    }
} else {
    echo "Show ID 10 not found\n";
}

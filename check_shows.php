<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$shows = App\Models\Show::orderBy('created_at', 'desc')->limit(3)->get(['id', 'name', 'audio_file', 'created_at']);

echo "=== LATEST 3 SHOWS ===\n\n";
foreach ($shows as $show) {
    echo "ID: {$show->id}\n";
    echo "Name: {$show->name}\n";
    echo "Audio File: {$show->audio_file}\n";
    echo "Created: {$show->created_at}\n";
    echo "Storage URL: " . \Storage::url($show->audio_file) . "\n";
    echo "---\n\n";
}

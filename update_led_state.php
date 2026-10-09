<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Update LED state
$led = App\Models\LedState::first();

if ($led) {
    $led->update([
        'red' => 100,
        'green' => 150,
        'blue' => 255,
        'is_on' => true,
        'brightness' => 100,
    ]);
    echo "✅ LED state updated to ACTIVE with RGB(100, 150, 255)\n";
    echo "Status: " . ($led->is_on ? 'Active' : 'Inactive') . "\n";
} else {
    echo "❌ LED state not found in database\n";
}

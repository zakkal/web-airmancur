<?php
// Quick test scheduler - Open in browser: http://localhost:8000/test-scheduler

require __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "<h1>Scheduler Debug</h1>";
echo "<p>Current Time: " . now()->format('Y-m-d H:i:s') . "</p>";

echo "<h2>All Pending Schedules:</h2>";
$schedules = \App\Models\ShowSchedule::where('status', 'pending')
    ->orderBy('scheduled_at', 'desc')
    ->with('show')
    ->get();

if ($schedules->isEmpty()) {
    echo "<p style='color:red'>No pending schedules found!</p>";
} else {
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Show Name</th><th>Scheduled At</th><th>Status</th><th>Should Play?</th></tr>";
    foreach ($schedules as $s) {
        $shouldPlay = $s->scheduled_at <= now() ? 'YES' : 'NO';
        $color = $shouldPlay === 'YES' ? 'green' : 'orange';
        echo "<tr>";
        echo "<td>{$s->id}</td>";
        echo "<td>{$s->show->name}</td>";
        echo "<td>{$s->scheduled_at->format('Y-m-d H:i:s')}</td>";
        echo "<td>{$s->status}</td>";
        echo "<td style='color:{$color};font-weight:bold'>{$shouldPlay}</td>";
        echo "</tr>";
    }
    echo "</table>";
}

echo "<h2>Test Scheduler API:</h2>";
echo "<button onclick='testScheduler()'>Run Scheduler Now</button>";
echo "<div id='result'></div>";

echo "<script>
function testScheduler() {
    document.getElementById('result').innerHTML = 'Running...';
    fetch('/api/scheduler/run')
        .then(r => r.json())
        .then(data => {
            document.getElementById('result').innerHTML = '<pre>' + JSON.stringify(data, null, 2) + '</pre>';
        })
        .catch(err => {
            document.getElementById('result').innerHTML = '<p style=\"color:red\">Error: ' + err + '</p>';
        });
}
</script>";

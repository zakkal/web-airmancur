<?php
echo "Testing MySQL Connection Speed...\n\n";

$start = microtime(true);
try {
    $pdo = new PDO('mysql:host=localhost;dbname=projectwater', 'root', '');
    $connectionTime = (microtime(true) - $start) * 1000;
    echo "✅ Connection: " . round($connectionTime, 2) . "ms\n\n";
    
    // Test query
    $start = microtime(true);
    $stmt = $pdo->query("SELECT COUNT(*) FROM shows");
    $queryTime = (microtime(true) - $start) * 1000;
    echo "✅ Simple Query: " . round($queryTime, 2) . "ms\n\n";
    
    // Test insert
    $start = microtime(true);
    $stmt = $pdo->prepare("INSERT INTO show_schedules (show_id, scheduled_at, status, created_at, updated_at) VALUES (1, '2026-12-31 23:59:00', 'test', NOW(), NOW())");
    $stmt->execute();
    $insertTime = (microtime(true) - $start) * 1000;
    echo "✅ Insert: " . round($insertTime, 2) . "ms\n\n";
    
    // Clean up test
    $pdo->query("DELETE FROM show_schedules WHERE status = 'test'");
    
    echo "Total: " . round($connectionTime + $queryTime + $insertTime, 2) . "ms\n";
    
    if (($connectionTime + $queryTime + $insertTime) > 1000) {
        echo "\n⚠️  WARNING: MySQL is VERY SLOW!\n";
        echo "Possible causes:\n";
        echo "- Too many databases (you have 92 tables!)\n";
        echo "- Disk I/O slow\n";
        echo "- RAM insufficient\n";
    } else {
        echo "\n✅ MySQL speed is OK\n";
    }
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}

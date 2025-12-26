<?php

require_once __DIR__ . '/../vendor/autoload.php';

use M365Sync\Database\DatabaseConnection;

$configFile = __DIR__ . '/../config/config.php';

if (!file_exists($configFile)) {
    echo "Error: Configuration file not found at {$configFile}\n";
    echo "Please copy config/config.php.example to config/config.php and configure it.\n";
    exit(1);
}

$config = require $configFile;

echo "=== Testing Database Connection ===\n\n";

try {
    echo "Connecting to database...\n";
    $db = new DatabaseConnection($config['database']);
    echo "✓ Database connection: SUCCESS\n\n";
    
    echo "Testing table access...\n";
    $result = $db->select('bc_customer_clients_visits', ['visit_id'], ['LIMIT' => 5]);
    echo "✓ Table access: SUCCESS\n";
    echo "  Found " . count($result) . " record(s)\n\n";
    
    echo "=== All Tests Passed ===\n";
    exit(0);
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}


<?php

require_once __DIR__ . '/../vendor/autoload.php';

use M365Sync\Database\DatabaseConnection;

$configFile = __DIR__ . '/../config/config.php';

if (!file_exists($configFile)) {
    echo "Error: Configuration file not found\n";
    exit(1);
}

$config = require $configFile;

echo "=== Database Schema Exploration ===\n\n";

try {
    $db = new DatabaseConnection($config['database']);
    $medoo = $db->getConnection();
    
    echo "1. Listing all tables:\n";
    $tables = $medoo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    foreach ($tables as $table) {
        echo "   - $table\n";
    }
    
    echo "\n2. Checking for user/client related tables:\n";
    $userTables = array_filter($tables, function($table) {
        return stripos($table, 'user') !== false || 
               stripos($table, 'client') !== false || 
               stripos($table, 'employee') !== false;
    });
    
    if (empty($userTables)) {
        echo "   No obvious user/client tables found\n";
    } else {
        foreach ($userTables as $table) {
            echo "   Found: $table\n";
            try {
                $columns = $medoo->query("SHOW COLUMNS FROM `$table`")->fetchAll(PDO::FETCH_COLUMN);
                echo "      Columns: " . implode(', ', $columns) . "\n";
                
                // Check if it has email or client_id
                $hasEmail = false;
                $hasClientId = false;
                foreach ($columns as $col) {
                    if (stripos($col, 'email') !== false) $hasEmail = true;
                    if (stripos($col, 'client_id') !== false) $hasClientId = true;
                }
                
                if ($hasEmail || $hasClientId) {
                    echo "      ⚠️  This table might be relevant for user mapping!\n";
                    echo "      Sample data:\n";
                    try {
                        $stmt = $medoo->query("SELECT * FROM `$table` LIMIT 2");
                        $sample = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        if (!empty($sample)) {
                            foreach ($sample as $row) {
                                $output = json_encode($row, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
                                $output = preg_replace('/^/m', '         ', $output);
                                echo $output . "\n";
                            }
                        } else {
                            echo "         (No data in table)\n";
                        }
                    } catch (Exception $e) {
                        echo "         Error: " . $e->getMessage() . "\n";
                    }
                }
            } catch (Exception $e) {
                echo "      Error reading table: " . $e->getMessage() . "\n";
            }
            echo "\n";
        }
    }
    
    echo "\n3. Visits table structure:\n";
    $visitColumns = $medoo->query("SHOW COLUMNS FROM bc_customer_clients_visits")->fetchAll(PDO::FETCH_ASSOC);
    echo "   Columns in bc_customer_clients_visits:\n";
    foreach ($visitColumns as $col) {
        $key = $col['Field'];
        $type = $col['Type'];
        $null = $col['Null'] === 'YES' ? 'NULL' : 'NOT NULL';
        echo "   - $key ($type, $null)\n";
    }
    
    echo "\n4. Sample visits data:\n";
    $visits = $db->select('bc_customer_clients_visits', 
        ['visit_id', 'visit_client_id', 'visit_customer_id', 'visit_date', 'visit_city'], 
        ['LIMIT' => 5]
    );
    if (empty($visits)) {
        echo "   No visits found in database\n";
    } else {
        foreach ($visits as $visit) {
            echo "   Visit ID: {$visit['visit_id']}, Client ID: {$visit['visit_client_id']}, Date: " . 
                 ($visit['visit_date'] ? date('Y-m-d H:i', $visit['visit_date']) : 'NULL') . "\n";
        }
    }
    
    echo "\n=== Exploration Complete ===\n";
    echo "\nLook for tables that might link visit_client_id to email addresses.\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}


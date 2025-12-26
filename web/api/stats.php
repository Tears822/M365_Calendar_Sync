<?php

header('Content-Type: application/json');
require_once __DIR__ . '/../../vendor/autoload.php';

use M365Sync\Database\DatabaseConnection;

$configFile = __DIR__ . '/../../config/config.php';

if (!file_exists($configFile)) {
    http_response_code(500);
    echo json_encode(['error' => 'Configuration file not found']);
    exit;
}

try {
    $config = require $configFile;
    $db = new DatabaseConnection($config['database']);
    $medoo = $db->getConnection();
    
    $stats = [
        'sync_status' => [
            'success' => 0,
            'failed' => 0,
            'pending' => 0,
            'total' => 0
        ],
        'recent_activity' => [],
        'last_sync' => null
    ];
    
    try {
        $stmt = $medoo->query("SELECT sync_status, COUNT(*) as count FROM m365_sync_status GROUP BY sync_status");
        $syncData = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($syncData as $row) {
            $status = $row['sync_status'] ?? 'pending';
            $count = (int)($row['count'] ?? 0);
            $stats['sync_status'][$status] = $count;
            $stats['sync_status']['total'] += $count;
        }
    } catch (\Exception $e) {
    }
    
    try {
        $stmt = $medoo->query("SELECT * FROM m365_sync_status ORDER BY sync_date DESC LIMIT 10");
        $recent = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $stats['recent_activity'] = array_map(function($row) {
            return [
                'visit_id' => (int)$row['visit_id'],
                'status' => $row['sync_status'],
                'user_email' => $row['user_email'],
                'sync_date' => $row['sync_date'] ? date('Y-m-d H:i:s', $row['sync_date']) : null,
                'error_message' => $row['error_message']
            ];
        }, $recent);
        
        if (!empty($recent) && isset($recent[0]['sync_date'])) {
            $stats['last_sync'] = date('Y-m-d H:i:s', $recent[0]['sync_date']);
        }
    } catch (\Exception $e) {
    }
    
    echo json_encode($stats);
} catch (\Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}


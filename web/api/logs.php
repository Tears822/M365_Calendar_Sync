<?php

header('Content-Type: application/json');
require_once __DIR__ . '/../../vendor/autoload.php';

$configFile = __DIR__ . '/../../config/config.php';

if (!file_exists($configFile)) {
    http_response_code(500);
    echo json_encode(['error' => 'Configuration file not found']);
    exit;
}

try {
    $config = require $configFile;
    $logFile = $config['sync']['log_file'] ?? __DIR__ . '/../../logs/sync.log';
    
    $lines = 100;
    if (isset($_GET['lines']) && is_numeric($_GET['lines'])) {
        $lines = min((int)$_GET['lines'], 500);
    }
    
    $logs = [];
    
    if (file_exists($logFile)) {
        $file = new SplFileObject($logFile);
        $file->seek(PHP_INT_MAX);
        $totalLines = $file->key();
        
        $startLine = max(0, $totalLines - $lines);
        $file->seek($startLine);
        
        while (!$file->eof()) {
            $line = trim($file->current());
            if (!empty($line)) {
                $logs[] = $line;
            }
            $file->next();
        }
    }
    
    echo json_encode([
        'logs' => $logs,
        'total_lines' => $totalLines ?? 0,
        'returned_lines' => count($logs)
    ]);
} catch (\Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}


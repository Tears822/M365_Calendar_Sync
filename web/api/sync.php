<?php

header('Content-Type: application/json');
require_once __DIR__ . '/../../vendor/autoload.php';

use M365Sync\Application;
use M365Sync\Exceptions\Exception as M365SyncException;

$configFile = __DIR__ . '/../../config/config.php';

if (!file_exists($configFile)) {
    http_response_code(500);
    echo json_encode(['error' => 'Configuration file not found']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

try {
    $config = require $configFile;
    $app = new Application($config);
    $syncService = $app->getSyncService();
    
    $sinceTimestamp = null;
    if (isset($_POST['since']) && is_numeric($_POST['since'])) {
        $sinceTimestamp = (int)$_POST['since'];
    }
    
    $results = $syncService->syncAllPendingVisits($sinceTimestamp);
    
    echo json_encode([
        'success' => true,
        'results' => $results
    ]);
} catch (M365SyncException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
} catch (\Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Unexpected error: ' . $e->getMessage()
    ]);
}


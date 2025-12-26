#!/usr/bin/env php
<?php

require_once __DIR__ . '/../vendor/autoload.php';

use M365Sync\Application;
use M365Sync\Exceptions\Exception as M365SyncException;

$configFile = __DIR__ . '/../config/config.php';

if (!file_exists($configFile)) {
    echo "Error: Configuration file not found at {$configFile}\n";
    echo "Please copy config.php.example to config.php and configure it.\n";
    exit(1);
}

try {
    $config = require $configFile;
    $app = new Application($config);
    $syncService = $app->getSyncService();
    $logger = $app->getLogger();

    $logger->info('Starting calendar sync cronjob');

    $sinceTimestamp = isset($argv[1]) ? (int)$argv[1] : null;
    $results = $syncService->syncAllPendingVisits($sinceTimestamp);

    $logger->info('Calendar sync cronjob completed', $results);
    
    echo sprintf(
        "Sync completed: %d total, %d success, %d failed\n",
        $results['total'],
        $results['success'],
        $results['failed']
    );

    exit($results['failed'] > 0 ? 1 : 0);
} catch (M365SyncException $e) {
    if (isset($logger)) {
        $logger->error('Fatal error in sync cronjob', ['error' => $e->getMessage()]);
    }
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
} catch (\Exception $e) {
    echo "Unexpected error: " . $e->getMessage() . "\n";
    exit(1);
}


<?php

require_once __DIR__ . '/../vendor/autoload.php';

use M365Sync\M365\Auth\M365Authenticator;
use M365Sync\Logger\FileLogger;

$configFile = __DIR__ . '/../config/config.php';

if (!file_exists($configFile)) {
    echo "Error: Configuration file not found at {$configFile}\n";
    echo "Please copy config/config.php.example to config/config.php and configure it.\n";
    exit(1);
}

$config = require $configFile;

echo "=== Testing M365 Authentication ===\n\n";

try {
    $logFile = $config['sync']['log_file'] ?? __DIR__ . '/../logs/test-auth.log';
    $logger = new FileLogger($logFile, 'DEBUG');
    
    echo "Authenticating to M365...\n";
    echo "Tenant: " . $config['m365']['tenant_name'] . "\n";
    echo "Username: " . $config['m365']['username'] . "\n\n";
    
    $auth = new M365Authenticator($config['m365'], $logger);
    $client = $auth->getClient();
    
    echo "✓ Authentication: SUCCESS\n\n";
    
    echo "Fetching user information...\n";
    $me = $client->getMe()->get()->executeQuery();
    echo "✓ User: " . $me->getDisplayName() . "\n";
    echo "✓ Email: " . $me->getMail() . "\n\n";
    
    echo "=== Authentication Test Passed ===\n";
    exit(0);
    
} catch (Exception $e) {
    echo "✗ Authentication failed: " . $e->getMessage() . "\n";
    echo "\nCheck your M365 credentials in config/config.php\n";
    exit(1);
}


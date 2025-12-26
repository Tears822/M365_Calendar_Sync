<?php

namespace M365Sync\M365\Auth;

use Office365\GraphServiceClient;
use M365Sync\Exceptions\M365Exception;
use M365Sync\Logger\LoggerInterface;

class M365Authenticator
{
    private string $tenantName;
    private ?string $clientId;
    private string $username;
    private string $password;
    private ?GraphServiceClient $client = null;
    private LoggerInterface $logger;

    public function __construct(array $config, LoggerInterface $logger)
    {
        $this->tenantName = $config['tenant_name'];
        $this->clientId = $config['client_id'] ?? null;
        $this->username = $config['username'];
        $this->password = $config['password'];
        $this->logger = $logger;
    }

    public function getClient(): GraphServiceClient
    {
        if ($this->client === null) {
            $this->authenticate();
        }
        return $this->client;
    }

    public function authenticate(): void
    {
        try {
            $clientId = $this->clientId ?? $this->getDefaultClientId();
            
            $this->logger->debug('Authenticating to M365', [
                'tenant' => $this->tenantName,
                'username' => $this->username,
                'client_id' => $clientId
            ]);

            $this->client = GraphServiceClient::withUserCredentials(
                $this->tenantName,
                $clientId,
                $this->username,
                $this->password
            );

            $this->logger->info('Successfully authenticated to M365');
        } catch (\Exception $e) {
            $this->logger->error('M365 authentication failed', [
                'error' => $e->getMessage()
            ]);
            throw new M365Exception("Authentication failed: " . $e->getMessage(), 0, $e);
        }
    }

    private function getDefaultClientId(): string
    {
        return '14d82eec-204b-4c2f-b7e8-296a70dab67e';
    }

    public function reset(): void
    {
        $this->client = null;
    }
}


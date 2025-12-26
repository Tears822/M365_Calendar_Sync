<?php

namespace M365Sync;

use M365Sync\Database\DatabaseConnection;
use M365Sync\Logger\FileLogger;
use M365Sync\M365\Auth\M365Authenticator;
use M365Sync\M365\Calendar\CalendarService;
use M365Sync\M365\Calendar\EventMapper;
use M365Sync\Sync\SyncService;
use M365Sync\Sync\SyncStatusTracker;
use M365Sync\Sync\VisitRepository;

class Application
{
    private array $config;
    private DatabaseConnection $db;
    private FileLogger $logger;
    private M365Authenticator $authenticator;
    private CalendarService $calendarService;
    private SyncService $syncService;

    public function __construct(array $config)
    {
        $this->config = $config;
        $this->initializeServices();
    }

    private function initializeServices(): void
    {
        $this->logger = new FileLogger(
            $this->config['sync']['log_file'],
            $this->config['sync']['log_level']
        );

        $this->db = new DatabaseConnection($this->config['database']);

        $this->authenticator = new M365Authenticator($this->config['m365'], $this->logger);

        $eventMapper = new EventMapper($this->config['sync']['timezone']);
        $this->calendarService = new CalendarService(
            $this->authenticator->getClient(),
            $eventMapper,
            $this->logger
        );

        $visitRepository = new VisitRepository($this->db, $this->logger);
        $statusTracker = new SyncStatusTracker($this->db, $this->logger);

        $this->syncService = new SyncService(
            $visitRepository,
            $statusTracker,
            $this->calendarService,
            $this->logger,
            $this->config['user_mapping'] ?? []
        );
    }

    public function getSyncService(): SyncService
    {
        return $this->syncService;
    }

    public function getLogger(): FileLogger
    {
        return $this->logger;
    }
}


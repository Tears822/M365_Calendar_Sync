<?php

namespace M365Sync\Sync;

use M365Sync\Database\DatabaseInterface;
use M365Sync\Logger\LoggerInterface;

class SyncStatusTracker
{
    private DatabaseInterface $db;
    private LoggerInterface $logger;
    private const TABLE_NAME = 'm365_sync_status';

    public function __construct(DatabaseInterface $db, LoggerInterface $logger)
    {
        $this->db = $db;
        $this->logger = $logger;
        $this->ensureTableExists();
    }

    public function getEventId(int $visitId): ?string
    {
        try {
            $data = $this->db->select(self::TABLE_NAME, ['m365_event_id'], [
                'visit_id' => $visitId,
                'sync_status' => 'success'
            ]);

            return !empty($data) ? $data[0]['m365_event_id'] : null;
        } catch (\Exception $e) {
            $this->logger->debug('Failed to get event ID', [
                'visit_id' => $visitId,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    public function recordSuccess(int $visitId, string $eventId, string $userEmail): void
    {
        try {
            $existing = $this->db->select(self::TABLE_NAME, ['id'], ['visit_id' => $visitId]);

            $data = [
                'visit_id' => $visitId,
                'm365_event_id' => $eventId,
                'user_email' => $userEmail,
                'sync_status' => 'success',
                'sync_date' => time(),
                'error_message' => null
            ];

            if (!empty($existing)) {
                $this->db->update(self::TABLE_NAME, $data, ['visit_id' => $visitId]);
            } else {
                $this->db->insert(self::TABLE_NAME, $data);
            }

            $this->logger->debug('Recorded sync success', [
                'visit_id' => $visitId,
                'event_id' => $eventId
            ]);
        } catch (\Exception $e) {
            $this->logger->error('Failed to record sync success', [
                'visit_id' => $visitId,
                'error' => $e->getMessage()
            ]);
        }
    }

    public function recordFailure(int $visitId, string $errorMessage, ?string $userEmail = null): void
    {
        try {
            $existing = $this->db->select(self::TABLE_NAME, ['id'], ['visit_id' => $visitId]);

            $data = [
                'visit_id' => $visitId,
                'user_email' => $userEmail,
                'sync_status' => 'failed',
                'sync_date' => time(),
                'error_message' => substr($errorMessage, 0, 500)
            ];

            if (!empty($existing)) {
                $this->db->update(self::TABLE_NAME, $data, ['visit_id' => $visitId]);
            } else {
                $data['m365_event_id'] = null;
                $this->db->insert(self::TABLE_NAME, $data);
            }
        } catch (\Exception $e) {
            $this->logger->error('Failed to record sync failure', [
                'visit_id' => $visitId,
                'error' => $e->getMessage()
            ]);
        }
    }

    private function ensureTableExists(): void
    {
        try {
            $this->db->select(self::TABLE_NAME, ['id'], ['LIMIT' => 1]);
        } catch (\Exception $e) {
            $this->logger->warning('Sync status table does not exist, creating it');
            $this->createTable();
        }
    }

    private function createTable(): void
    {
        $sql = "CREATE TABLE IF NOT EXISTS `" . self::TABLE_NAME . "` (
            `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            `visit_id` bigint(20) unsigned NOT NULL,
            `m365_event_id` varchar(255) DEFAULT NULL,
            `user_email` varchar(255) DEFAULT NULL,
            `sync_status` enum('success','failed','pending') DEFAULT 'pending',
            `sync_date` int(10) unsigned DEFAULT NULL,
            `error_message` text,
            PRIMARY KEY (`id`),
            UNIQUE KEY `visit_id` (`visit_id`),
            KEY `sync_status` (`sync_status`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8";

        try {
            $this->db->query($sql);
            $this->logger->info('Created sync status tracking table');
        } catch (\Exception $e) {
            $this->logger->error('Failed to create sync status table', ['error' => $e->getMessage()]);
        }
    }
}


<?php

namespace M365Sync\Sync;

use M365Sync\Database\DatabaseInterface;
use M365Sync\Models\Visit;
use M365Sync\Logger\LoggerInterface;

class VisitRepository
{
    private DatabaseInterface $db;
    private LoggerInterface $logger;
    private const TABLE_NAME = 'bc_customer_clients_visits';

    public function __construct(DatabaseInterface $db, LoggerInterface $logger)
    {
        $this->db = $db;
        $this->logger = $logger;
    }

    public function getVisitsToSync(int $sinceTimestamp = null): array
    {
        try {
            $where = [
                'visit_date[>=]' => $sinceTimestamp ?? time(),
                'visit_date[!]' => null
            ];

            $data = $this->db->select(self::TABLE_NAME, ['*'], $where);
            
            $visits = [];
            foreach ($data as $row) {
                $visit = new Visit($row);
                if ($visit->hasValidDate()) {
                    $visits[] = $visit;
                }
            }

            $this->logger->debug('Fetched visits to sync', [
                'count' => count($visits),
                'since_timestamp' => $sinceTimestamp
            ]);

            return $visits;
        } catch (\Exception $e) {
            $this->logger->error('Failed to fetch visits', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    public function getVisitById(int $visitId): ?Visit
    {
        try {
            $data = $this->db->select(self::TABLE_NAME, ['*'], ['visit_id' => $visitId]);
            
            if (empty($data)) {
                return null;
            }

            return new Visit($data[0]);
        } catch (\Exception $e) {
            $this->logger->error('Failed to fetch visit by ID', [
                'visit_id' => $visitId,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    public function getVisitsModifiedSince(int $timestamp): array
    {
        try {
            $where = [
                'visit_dateupdated[>=]' => $timestamp,
                'visit_date[!]' => null
            ];

            $data = $this->db->select(self::TABLE_NAME, ['*'], $where);
            
            $visits = [];
            foreach ($data as $row) {
                $visit = new Visit($row);
                if ($visit->hasValidDate()) {
                    $visits[] = $visit;
                }
            }

            return $visits;
        } catch (\Exception $e) {
            $this->logger->error('Failed to fetch modified visits', ['error' => $e->getMessage()]);
            throw $e;
        }
    }
}


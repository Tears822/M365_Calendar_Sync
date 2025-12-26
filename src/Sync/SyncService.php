<?php

namespace M365Sync\Sync;

use M365Sync\M365\Calendar\CalendarService;
use M365Sync\Models\Visit;
use M365Sync\Logger\LoggerInterface;
use M365Sync\Exceptions\M365Exception;

class SyncService
{
    private VisitRepository $visitRepository;
    private SyncStatusTracker $statusTracker;
    private CalendarService $calendarService;
    private LoggerInterface $logger;
    private array $userMapping;

    public function __construct(
        VisitRepository $visitRepository,
        SyncStatusTracker $statusTracker,
        CalendarService $calendarService,
        LoggerInterface $logger,
        array $userMapping = []
    ) {
        $this->visitRepository = $visitRepository;
        $this->statusTracker = $statusTracker;
        $this->calendarService = $calendarService;
        $this->logger = $logger;
        $this->userMapping = $userMapping;
    }

    public function syncVisit(Visit $visit, ?string $userEmail = null): bool
    {
        if (!$visit->hasValidDate()) {
            $this->logger->warning('Visit has invalid date, skipping', ['visit_id' => $visit->visitId]);
            return false;
        }

        if ($userEmail === null) {
            $userEmail = $this->getUserEmailForVisit($visit);
        }

        if ($userEmail === null) {
            $this->logger->warning('No user email found for visit', ['visit_id' => $visit->visitId]);
            $this->statusTracker->recordFailure($visit->visitId, 'No user email mapping found');
            return false;
        }

        try {
            $existingEventId = $this->statusTracker->getEventId($visit->visitId);

            if ($existingEventId) {
                $this->calendarService->updateEvent($userEmail, $existingEventId, $visit);
                $this->logger->info('Updated existing calendar event', [
                    'visit_id' => $visit->visitId,
                    'event_id' => $existingEventId
                ]);
            } else {
                $eventId = $this->calendarService->createEventForUser($userEmail, $visit);
                $this->statusTracker->recordSuccess($visit->visitId, $eventId, $userEmail);
                $this->logger->info('Created new calendar event', [
                    'visit_id' => $visit->visitId,
                    'event_id' => $eventId
                ]);
            }

            return true;
        } catch (M365Exception $e) {
            $this->statusTracker->recordFailure($visit->visitId, $e->getMessage(), $userEmail);
            $this->logger->error('Failed to sync visit', [
                'visit_id' => $visit->visitId,
                'error' => $e->getMessage()
            ]);
            return false;
        } catch (\Exception $e) {
            $this->statusTracker->recordFailure($visit->visitId, $e->getMessage(), $userEmail);
            $this->logger->error('Unexpected error during sync', [
                'visit_id' => $visit->visitId,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    public function syncAllPendingVisits(int $sinceTimestamp = null): array
    {
        $this->logger->info('Starting sync of all pending visits', ['since_timestamp' => $sinceTimestamp]);

        $visits = $this->visitRepository->getVisitsToSync($sinceTimestamp);
        $results = [
            'total' => count($visits),
            'success' => 0,
            'failed' => 0
        ];

        foreach ($visits as $visit) {
            if ($this->syncVisit($visit)) {
                $results['success']++;
            } else {
                $results['failed']++;
            }
        }

        $this->logger->info('Completed sync of pending visits', $results);
        return $results;
    }

    private function getUserEmailForVisit(Visit $visit): ?string
    {
        if (isset($this->userMapping[$visit->visitClientId])) {
            return $this->userMapping[$visit->visitClientId];
        }

        return null;
    }

    public function setUserMapping(array $userMapping): void
    {
        $this->userMapping = $userMapping;
    }
}


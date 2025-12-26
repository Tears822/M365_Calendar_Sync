<?php

namespace M365Sync\M365\Calendar;

use Office365\GraphServiceClient;
use Office365\Outlook\Events\Event;
use Office365\Outlook\ItemBody;
use Office365\Outlook\BodyType;
use Office365\Outlook\Location;
use M365Sync\Exceptions\M365Exception;
use M365Sync\Logger\LoggerInterface;
use M365Sync\Models\Visit;

class CalendarService
{
    private GraphServiceClient $client;
    private EventMapper $mapper;
    private LoggerInterface $logger;

    public function __construct(
        GraphServiceClient $client,
        EventMapper $mapper,
        LoggerInterface $logger
    ) {
        $this->client = $client;
        $this->mapper = $mapper;
        $this->logger = $logger;
    }

    public function createEventForUser(string $userEmail, Visit $visit): string
    {
        try {
            $this->logger->debug('Creating calendar event', [
                'user_email' => $userEmail,
                'visit_id' => $visit->visitId
            ]);

            $eventData = $this->mapper->mapVisitToEventData($visit);
            $user = $this->client->getUsers()->getByUserPrincipalName($userEmail);
            $event = $user->getEvents()->add();

            $event->setSubject($eventData['subject']);
            $event->setBody(new ItemBody(BodyType::Text, $eventData['body']));
            $event->setStart($eventData['start']);
            $event->setEnd($eventData['end']);

            if ($eventData['location']) {
                $location = new Location();
                $location->DisplayName = $eventData['location'];
                $event->setLocation($location);
            }

            $this->client->executeQuery();

            $eventId = $event->getId();
            $this->logger->info('Calendar event created successfully', [
                'event_id' => $eventId,
                'visit_id' => $visit->visitId,
                'user_email' => $userEmail
            ]);

            return $eventId;
        } catch (\Exception $e) {
            $this->logger->error('Failed to create calendar event', [
                'error' => $e->getMessage(),
                'visit_id' => $visit->visitId,
                'user_email' => $userEmail
            ]);
            throw new M365Exception("Failed to create event: " . $e->getMessage(), 0, $e);
        }
    }

    public function updateEvent(string $userEmail, string $eventId, Visit $visit): void
    {
        try {
            $this->logger->debug('Updating calendar event', [
                'event_id' => $eventId,
                'visit_id' => $visit->visitId
            ]);

            $eventData = $this->mapper->mapVisitToEventData($visit);
            $user = $this->client->getUsers()->getByUserPrincipalName($userEmail);
            $event = $user->getEvents()->getById($eventId);

            $event->setSubject($eventData['subject']);
            $event->setBody(new ItemBody(BodyType::Text, $eventData['body']));
            $event->setStart($eventData['start']);
            $event->setEnd($eventData['end']);

            if ($eventData['location']) {
                $location = new Location();
                $location->DisplayName = $eventData['location'];
                $event->setLocation($location);
            }

            $event->update();
            $this->client->executeQuery();

            $this->logger->info('Calendar event updated successfully', [
                'event_id' => $eventId,
                'visit_id' => $visit->visitId
            ]);
        } catch (\Exception $e) {
            $this->logger->error('Failed to update calendar event', [
                'error' => $e->getMessage(),
                'event_id' => $eventId,
                'visit_id' => $visit->visitId
            ]);
            throw new M365Exception("Failed to update event: " . $e->getMessage(), 0, $e);
        }
    }

    public function deleteEvent(string $userEmail, string $eventId): void
    {
        try {
            $this->logger->debug('Deleting calendar event', ['event_id' => $eventId]);

            $user = $this->client->getUsers()->getByUserPrincipalName($userEmail);
            $event = $user->getEvents()->getById($eventId);
            $event->deleteObject();
            $this->client->executeQuery();

            $this->logger->info('Calendar event deleted successfully', ['event_id' => $eventId]);
        } catch (\Exception $e) {
            $this->logger->error('Failed to delete calendar event', [
                'error' => $e->getMessage(),
                'event_id' => $eventId
            ]);
            throw new M365Exception("Failed to delete event: " . $e->getMessage(), 0, $e);
        }
    }
}


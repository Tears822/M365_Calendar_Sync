<?php

namespace M365Sync\M365\Calendar;

use M365Sync\Models\Visit;
use Office365\Outlook\DateTimeTimeZone;
use DateTime;
use DateTimeZone;

class EventMapper
{
    private string $timezone;

    public function __construct(string $timezone = 'Europe/Zurich')
    {
        $this->timezone = $timezone;
    }

    public function mapVisitToEventData(Visit $visit): array
    {
        $subject = $this->generateSubject($visit);
        $body = $this->generateBody($visit);
        $location = $this->generateLocation($visit);
        $start = $this->createDateTimeTimeZone($visit->visitDate);
        $end = $this->createDateTimeTimeZone($visit->getEndTimestamp());

        return [
            'subject' => $subject,
            'body' => $body,
            'location' => $location,
            'start' => $start,
            'end' => $end
        ];
    }

    private function generateSubject(Visit $visit): string
    {
        $parts = ['Customer Visit'];
        if ($visit->visitCity) {
            $parts[] = $visit->visitCity;
        }
        return implode(' - ', $parts);
    }

    private function generateBody(Visit $visit): string
    {
        $lines = [];
        
        if ($visit->visitRemarks) {
            $lines[] = $visit->visitRemarks;
        }
        
        if ($visit->visitLocal) {
            $lines[] = "Location: " . $visit->visitLocal;
        }

        $lines[] = "Visit ID: " . $visit->visitId;
        $lines[] = "Client ID: " . $visit->visitClientId;
        $lines[] = "Customer ID: " . $visit->visitCustomerId;

        return implode("\n\n", $lines);
    }

    private function generateLocation(Visit $visit): ?string
    {
        $parts = array_filter([$visit->visitLocal, $visit->visitCity]);
        return !empty($parts) ? implode(', ', $parts) : null;
    }

    private function createDateTimeTimeZone(int $timestamp): DateTimeTimeZone
    {
        $dateTime = new DateTime('@' . $timestamp);
        $dateTime->setTimezone(new DateTimeZone($this->timezone));
        
        $dateTimeZone = new DateTimeTimeZone();
        $dateTimeZone->DateTime = $dateTime->format('Y-m-d\TH:i:s');
        $dateTimeZone->TimeZone = $this->timezone;
        
        return $dateTimeZone;
    }
}


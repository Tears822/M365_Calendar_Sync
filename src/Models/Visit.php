<?php

namespace M365Sync\Models;

class Visit
{
    public int $visitId;
    public int $visitClientId;
    public int $visitCustomerId;
    public ?int $visitAgencyId;
    public ?int $visitDate;
    public ?int $visitTo;
    public ?string $visitCity;
    public ?string $visitLocal;
    public ?string $visitRemarks;
    public ?int $visitDateadded;
    public ?int $visitDateupdated;

    public function __construct(array $data)
    {
        $this->visitId = (int) $data['visit_id'];
        $this->visitClientId = (int) $data['visit_client_id'];
        $this->visitCustomerId = (int) $data['visit_customer_id'];
        $this->visitAgencyId = isset($data['visit_agency_id']) ? (int) $data['visit_agency_id'] : null;
        $this->visitDate = isset($data['visit_date']) ? (int) $data['visit_date'] : null;
        $this->visitTo = isset($data['visit_to']) ? (int) $data['visit_to'] : null;
        $this->visitCity = $data['visit_city'] ?? null;
        $this->visitLocal = $data['visit_local'] ?? null;
        $this->visitRemarks = $data['visit_remarks'] ?? null;
        $this->visitDateadded = isset($data['visit_dateadded']) ? (int) $data['visit_dateadded'] : null;
        $this->visitDateupdated = isset($data['visit_dateupdated']) ? (int) $data['visit_dateupdated'] : null;
    }

    public function hasValidDate(): bool
    {
        return $this->visitDate !== null && $this->visitDate > 0;
    }

    public function getEndTimestamp(): int
    {
        if ($this->visitTo !== null && $this->visitTo > 0) {
            return $this->visitTo;
        }
        return $this->visitDate + 3600;
    }

    public function toArray(): array
    {
        return [
            'visit_id' => $this->visitId,
            'visit_client_id' => $this->visitClientId,
            'visit_customer_id' => $this->visitCustomerId,
            'visit_agency_id' => $this->visitAgencyId,
            'visit_date' => $this->visitDate,
            'visit_to' => $this->visitTo,
            'visit_city' => $this->visitCity,
            'visit_local' => $this->visitLocal,
            'visit_remarks' => $this->visitRemarks,
            'visit_dateadded' => $this->visitDateadded,
            'visit_dateupdated' => $this->visitDateupdated
        ];
    }
}


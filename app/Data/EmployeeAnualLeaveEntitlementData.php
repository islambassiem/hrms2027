<?php

namespace App\Data;

use Carbon\CarbonImmutable;
use Spatie\LaravelData\Data;

class EmployeeAnualLeaveEntitlementData extends Data
{
    public function __construct(
        public int $employee_id,
        public int $days_per_year,
        public CarbonImmutable $effective_from,
        public ?CarbonImmutable $effective_to,
        public ?string $reason,
    ) {}
}

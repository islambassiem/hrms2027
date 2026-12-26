<?php

namespace App\Data;

use App\Enums\WorkflowStatusEnum;
use Carbon\CarbonImmutable;
use Spatie\LaravelData\Data;

class LeaveRequestData extends Data
{
    public function __construct(
        public int $employee_id,
        public int $leave_type_id,
        public CarbonImmutable $start_date,
        public CarbonImmutable $end_date,
        public ?CarbonImmutable $event_date,
        public ?WorkflowStatusEnum $status = WorkflowStatusEnum::PENDING,
        public ?string $reason = null,
    ) {}
}

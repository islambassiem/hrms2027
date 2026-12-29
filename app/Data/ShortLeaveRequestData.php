<?php

namespace App\Data;

use App\Enums\ShortLeaveRequestTypeEnum;
use App\Enums\WorkflowStatusEnum;
use Carbon\CarbonImmutable;
use Spatie\LaravelData\Data;

class ShortLeaveRequestData extends Data
{
    public function __construct(
        public ?int $employee_id,
        public ShortLeaveRequestTypeEnum $type,
        public CarbonImmutable $date,
        public CarbonImmutable $from,
        public CarbonImmutable $to,
        public ?WorkflowStatusEnum $status = WorkflowStatusEnum::PENDING
    ) {}
}

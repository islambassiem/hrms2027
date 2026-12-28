<?php

namespace App\Data;

use App\Enums\LeaveTransactionTypeEnum;
use Spatie\LaravelData\Data;

class LeaveTransactionData extends Data
{
    public function __construct(
        public int $employee_id,
        public int $leave_type_id,
        public ?int $leave_request_id,
        public LeaveTransactionTypeEnum $entry_type,
        public float $days,
        public int $pay_rate,
        public ?string $note
    ) {}
}

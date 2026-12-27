<?php

namespace App\Data;

use Spatie\LaravelData\Data;

class AnnualLeaveBalanceData extends Data
{
    public function __construct(
        public int $employee_id,
        public float $balance
    ) {}
}

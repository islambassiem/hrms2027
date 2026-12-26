<?php

namespace App\Data;

use Carbon\CarbonImmutable;
use Spatie\LaravelData\Data;

class SickLeaveCycleData extends Data
{
    public function __construct(
        public int $employee_id,
        public CarbonImmutable $starts_on,
        public ?CarbonImmutable $ends_on,
    ) {}
}

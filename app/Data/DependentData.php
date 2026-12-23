<?php

namespace App\Data;

use App\Enums\FamilyRelationshipEnum;
use Carbon\CarbonImmutable;
use Spatie\LaravelData\Data;

class DependentData extends Data
{
    public function __construct(
        public ?int $employee_id,
        public string $name_en,
        public string $name_ar,
        public string $identification,
        public int $gender_id,
        public CarbonImmutable $date_of_birth,
        public FamilyRelationshipEnum $relationship,
        public bool $has_insurance = false,
        public bool $has_ticket = false,
    ) {}
}

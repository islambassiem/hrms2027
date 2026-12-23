<?php

namespace App\Data;

use Carbon\CarbonImmutable;
use Spatie\LaravelData\Data;

class QualificationData extends Data
{
    public function __construct(
        public int $employee_id,
        public int $major_id,
        public ?int $minor_id,
        public ?int $educational_sublevel_id,
        public ?int $included_specialty_id,
        public ?string $institution_name,
        public ?string $college_name,
        public int $scientific_degree_id,
        public ?CarbonImmutable $graduation_date,
        public ?int $graduation_country_id,
        public bool $is_last_qualification,
        public ?int $rating_id,
        public ?float $gpa,
        public ?int $gpa_type_id,
        public ?int $study_type_id,
        public ?string $city,
        public bool $is_authenticated,
    ) {}
}

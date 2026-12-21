<?php

namespace App\Data;

use Carbon\CarbonImmutable;
use Illuminate\Http\UploadedFile;
use Spatie\LaravelData\Data;

class EmployeeData extends Data
{
    public function __construct(
        public ?int $user_id,
        public ?int $head_id,

        public string $employee_code,

        public string $first_name_ar,
        public ?string $middle_name_ar,
        public ?string $third_name_ar,
        public string $last_name_ar,

        public string $first_name_en,
        public ?string $middle_name_en,
        public ?string $third_name_en,
        public string $last_name_en,

        public int $gender_id,
        public ?int $marital_status_id,
        public ?int $religion_id,
        public int $nationality_id,
        public ?int $place_of_birth_id,
        public ?int $special_need_id,

        public int $category_id,
        public int $department_id,

        public ?string $email,
        public ?string $phone,
        public ?UploadedFile $avatar,

        public ?CarbonImmutable $date_of_birth,
        public ?CarbonImmutable $joining_date,
        public ?CarbonImmutable $resignation_date,

        public ?string $home_telephone_number,
        public ?string $home_country_identity,

        public bool $is_active = true,
    ) {}
}

<?php

namespace App\Data;

use Spatie\LaravelData\Data;

class EducationalSublevelData extends Data
{
    public function __construct(
        public string $name_en,
        public string $name_ar,
        public ?string $code = null,
        public int $sort_order = 0,
    ) {}
}

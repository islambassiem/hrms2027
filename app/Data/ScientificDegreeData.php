<?php

namespace App\Data;

use Spatie\LaravelData\Data;

class ScientificDegreeData extends Data
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string $name_en,
        public string $name_ar,
        public ?string $code = null,
        public int $sort_order = 0,
    ) {
        //
    }
}

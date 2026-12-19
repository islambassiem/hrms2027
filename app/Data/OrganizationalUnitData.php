<?php

namespace App\Data;

use App\Enums\OrganizationalUnitTypeEnum;
use Spatie\LaravelData\Data;

class OrganizationalUnitData extends Data
{
    public function __construct(
        public string $name_en,
        public string $name_ar,
        public OrganizationalUnitTypeEnum $type,
        public ?int $parent_id = null,
        public ?int $head_id = null,
        public ?string $code = null,
        public int $sort_order = 0,
    ) {}
}

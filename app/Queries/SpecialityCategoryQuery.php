<?php

namespace App\Queries;

use App\Contracts\QueryInterface;
use App\Models\SpecialityCategory;
use Illuminate\Database\Eloquent\Builder;

/**
 * @implements QueryInterface<SpecialityCategory>
 */
class SpecialityCategoryQuery implements QueryInterface
{
    public function query(): Builder
    {
        return SpecialityCategory::query()
            ->orderBy('sort_order');
    }
}

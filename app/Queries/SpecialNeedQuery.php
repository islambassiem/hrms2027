<?php

namespace App\Queries;

use App\Contracts\QueryInterface;
use App\Models\SpecialNeed;
use Illuminate\Database\Eloquent\Builder;

/**
 * @implements QueryInterface<SpecialNeed>
 */
class SpecialNeedQuery implements QueryInterface
{
    public function query(): Builder
    {
        return SpecialNeed::query()
            ->orderBy('sort_order');
    }
}

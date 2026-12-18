<?php

namespace App\Queries;

use App\Contracts\QueryInterface;
use App\Models\Religion;
use Illuminate\Database\Eloquent\Builder;

/**
 * @implements QueryInterface<Religion>
 */
class ReligionQuery implements QueryInterface
{
    /**
     * @return Builder<Religion>
     */
    public function query(): Builder
    {
        return Religion::query()
            ->orderBy('sort_order');
    }
}

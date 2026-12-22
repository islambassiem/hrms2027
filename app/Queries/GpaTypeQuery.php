<?php

namespace App\Queries;

use App\Contracts\QueryInterface;
use App\Models\GpaType;
use Illuminate\Database\Eloquent\Builder;

/**
 * @implements QueryInterface<GpaType>
 */
class GpaTypeQuery implements QueryInterface
{
    public function query(): Builder
    {
        return GpaType::query()
            ->orderBy('sort_by');
    }
}

<?php

namespace App\Queries;

use App\Contracts\QueryInterface;
use App\Models\MaritalStatus;
use Illuminate\Database\Eloquent\Builder;

/**
 * @implements QueryInterface<MaritalStatus>
 */
class MaritalStatusQuery implements QueryInterface
{
    /**
     * @return Builder<MaritalStatus>
     */
    public function query(): Builder
    {
        return MaritalStatus::query()
            ->orderBy('sort_order');
    }
}

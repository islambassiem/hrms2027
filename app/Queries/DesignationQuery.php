<?php

namespace App\Queries;

use App\Contracts\QueryInterface;
use App\Models\Designation;
use Illuminate\Database\Eloquent\Builder;

/**
 * @implements QueryInterface<Designation>
 */
class DesignationQuery implements QueryInterface
{
    public function query(): Builder
    {
        return Designation::query()
            ->orderBy('sort_order');
    }
}

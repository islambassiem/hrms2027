<?php

namespace App\Queries;

use App\Contracts\QueryInterface;
use App\Models\Gender;
use Illuminate\Database\Eloquent\Builder;

/**
 * @implements QueryInterface<Gender>
 */
class GenderQuery implements QueryInterface
{
    /**
     * @return Builder<Gender>
     */
    public function query(): Builder
    {
        return Gender::query()
            ->orderBy('sort_order');
    }
}

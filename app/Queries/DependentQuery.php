<?php

namespace App\Queries;

use App\Contracts\QueryInterface;
use App\Models\Dependent;
use Illuminate\Database\Eloquent\Builder;

/**
 * @implements QueryInterface<Dependent>
 */
class DependentQuery implements QueryInterface
{
    public function query(): Builder
    {
        return Dependent::query();
    }
}

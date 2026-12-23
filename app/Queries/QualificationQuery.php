<?php

namespace App\Queries;

use App\Contracts\QueryInterface;
use App\Models\Qualification;
use Illuminate\Database\Eloquent\Builder;

/**
 * @implements QueryInterface<Qualification>
 */
class QualificationQuery implements QueryInterface
{
    public function query(): Builder
    {
        return Qualification::query();
    }
}

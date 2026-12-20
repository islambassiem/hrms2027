<?php

namespace App\Queries;

use App\Contracts\QueryInterface;
use App\Models\ScientificDegree;
use Illuminate\Database\Eloquent\Builder;

/**
 * @implements QueryInterface<ScientificDegree>
 */
class ScientificDegreeQuery implements QueryInterface
{
    public function query(): Builder
    {
        return ScientificDegree::query()
            ->orderBy('sort_by');
    }
}

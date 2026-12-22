<?php

namespace App\Queries;

use App\Contracts\QueryInterface;
use App\Models\EducationalSublevel;
use Illuminate\Database\Eloquent\Builder;

/**
 * @implements QueryInterface<EducationalSublevel>
 */
class EducationalSublevelQuery implements QueryInterface
{
    /**
     * @return Builder<EducationalSublevel>
     */
    public function query(): Builder
    {
        return EducationalSublevel::query()
            ->orderBy('sort_order');
    }
}

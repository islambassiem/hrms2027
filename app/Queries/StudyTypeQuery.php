<?php

namespace App\Queries;

use App\Contracts\QueryInterface;
use App\Models\StudyType;
use Illuminate\Database\Eloquent\Builder;

/**
 * @implements QueryInterface<StudyType>
 */
class StudyTypeQuery implements QueryInterface
{
    public function query(): Builder
    {
        return StudyType::query()
            ->orderBy('order_by');
    }
}

<?php

namespace App\Queries;

use App\Contracts\QueryInterface;
use App\Models\QualificationGrade;
use Illuminate\Database\Eloquent\Builder;

/**
 * @implements QueryInterface<QualificationGrade>
 */
class QualificationGradeQuery implements QueryInterface
{
    public function query(): Builder
    {
        return QualificationGrade::query()
            ->orderBy('sort_order');
    }
}

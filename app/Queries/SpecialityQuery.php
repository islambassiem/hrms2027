<?php

namespace App\Queries;

use App\Contracts\QueryInterface;
use App\Models\Speciality;
use Illuminate\Database\Eloquent\Builder;

/**
 * @implements QueryInterface<Speciality>
 */
class SpecialityQuery implements QueryInterface
{
    public function query(): Builder
    {
        return Speciality::query()
            ->orderBy('sort_order');
    }
}

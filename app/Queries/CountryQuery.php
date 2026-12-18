<?php

namespace App\Queries;

use App\Contracts\QueryInterface;
use App\Models\Country;
use Illuminate\Database\Eloquent\Builder;

/**
 * @implements QueryInterface<Country>
 */
class CountryQuery implements QueryInterface
{
    public function query(): Builder
    {
        return Country::query()
            ->orderBy('sort_by');
    }
}

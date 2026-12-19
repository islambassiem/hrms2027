<?php

namespace App\Queries;

use App\Contracts\QueryInterface;
use App\Models\Organization;
use Illuminate\Database\Eloquent\Builder;

/**
 * @implements QueryInterface<Organization>
 */
class OrganizationQuery implements QueryInterface
{
    public function query(): Builder
    {
        return Organization::query()
            ->orderBy('sort_order');
    }
}

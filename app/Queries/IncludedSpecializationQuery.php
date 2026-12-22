<?php

namespace App\Queries;

use App\Contracts\QueryInterface;
use App\Models\IncludedSpecialization;
use Illuminate\Database\Eloquent\Builder;
use Override;

/**
 * @implements QueryInterface<IncludedSpecialization>
 */
class IncludedSpecializationQuery implements QueryInterface
{
    #[Override]
    public function query(): Builder
    {
        return IncludedSpecialization::query()
            ->orderBy('sort_order');
    }
}

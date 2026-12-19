<?php

namespace App\Queries;

use App\Contracts\QueryInterface;
use App\Models\Category;
use Illuminate\Database\Eloquent\Builder;

/**
 * @implements QueryInterface<Category>
 */
class CategoryQuery implements QueryInterface
{
    public function query(): Builder
    {
        return Category::query()
            ->orderBy('sort_order');
    }
}

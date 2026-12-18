<?php

namespace App\Contracts;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * @template TModel of Model
 */
interface QueryInterface
{
    /**
     * @return Builder<TModel>
     */
    public function query(): Builder;
}

<?php

namespace App\Concerns;

use Illuminate\Database\Eloquent\Casts\Attribute;

trait HasLocalizedName
{
    /**
     * @return Attribute<string, string>
     */
    protected function name(): Attribute
    {
        return Attribute::make(
            get: fn (): mixed => match (app()->getLocale()) {
                'ar' => $this->getAttribute('name_ar'),
                default => $this->getAttribute('name_en'),
            },
        );
    }
}

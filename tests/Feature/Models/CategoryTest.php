<?php

use App\Concerns\HasLocalizedName;
use App\Models\Category;

it('users HasLocalizedName trait', function (): void {
    expect(Category::class)
        ->toUseTrait(HasLocalizedName::class);
});

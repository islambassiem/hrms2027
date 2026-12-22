<?php

use App\Concerns\HasLocalizedName;
use App\Models\SpecialityCategory;

it('users HasLocalizedName trait', function (): void {
    expect(SpecialityCategory::class)
        ->toUseTrait(HasLocalizedName::class);
});

<?php

use App\Concerns\HasLocalizedName;
use App\Models\EducationalSublevel;

it('users HasLocalizedName trait', function (): void {
    expect(EducationalSublevel::class)
        ->toUseTrait(HasLocalizedName::class);
});

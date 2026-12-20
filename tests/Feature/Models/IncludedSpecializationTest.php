<?php

use App\Concerns\HasLocalizedName;
use App\Models\IncludedSpecialization;

it('users HasLocalizedName trait', function (): void {
    expect(IncludedSpecialization::class)
        ->toUseTrait(HasLocalizedName::class);
});

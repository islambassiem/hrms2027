<?php

use App\Concerns\HasLocalizedName;
use App\Models\Gender;

it('users HasLocalizedName trait', function (): void {
    expect(Gender::class)
        ->toUseTrait(HasLocalizedName::class);
});

<?php

use App\Concerns\HasLocalizedName;
use App\Models\Dependent;

it('users HasLocalizedName trait', function (): void {
    expect(Dependent::class)
        ->toUseTrait(HasLocalizedName::class);
});

<?php

use App\Concerns\HasLocalizedName;
use App\Models\Designation;

it('users HasLocalizedName trait', function (): void {
    expect(Designation::class)
        ->toUseTrait(HasLocalizedName::class);
});

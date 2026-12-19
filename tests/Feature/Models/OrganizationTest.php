<?php

use App\Concerns\HasLocalizedName;
use App\Models\Organization;

it('users HasLocalizedName trait', function (): void {
    expect(Organization::class)
        ->toUseTrait(HasLocalizedName::class);
});

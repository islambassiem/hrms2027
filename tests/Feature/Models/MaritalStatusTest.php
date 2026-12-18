<?php

use App\Concerns\HasLocalizedName;
use App\Models\MaritalStatus;

it('users HasLocalizedName trait', function (): void {
    expect(MaritalStatus::class)
        ->toUseTrait(HasLocalizedName::class);
});

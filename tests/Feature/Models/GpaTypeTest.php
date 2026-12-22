<?php

use App\Concerns\HasLocalizedName;
use App\Models\GpaType;

it('users HasLocalizedName trait', function (): void {
    expect(GpaType::class)
        ->toUseTrait(HasLocalizedName::class);
});

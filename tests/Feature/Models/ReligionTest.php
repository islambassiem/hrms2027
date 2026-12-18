<?php

use App\Concerns\HasLocalizedName;
use App\Models\Religion;

it('users HasLocalizedName trait', function (): void {
    expect(Religion::class)
        ->toUseTrait(HasLocalizedName::class);
});

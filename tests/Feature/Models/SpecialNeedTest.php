<?php

use App\Concerns\HasLocalizedName;
use App\Models\SpecialNeed;

it('users HasLocalizedName trait', function (): void {
    expect(SpecialNeed::class)
        ->toUseTrait(HasLocalizedName::class);
});

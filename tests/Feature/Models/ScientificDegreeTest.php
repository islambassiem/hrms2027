<?php

use App\Concerns\HasLocalizedName;
use App\Models\ScientificDegree;

it('users HasLocalizedName trait', function (): void {
    expect(ScientificDegree::class)
        ->toUseTrait(HasLocalizedName::class);
});

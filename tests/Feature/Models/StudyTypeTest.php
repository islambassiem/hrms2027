<?php

use App\Concerns\HasLocalizedName;
use App\Models\StudyType;

it('users HasLocalizedName trait', function (): void {
    expect(StudyType::class)
        ->toUseTrait(HasLocalizedName::class);
});

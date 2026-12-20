<?php

use App\Concerns\HasLocalizedName;
use App\Models\QualificationGrade;

it('users HasLocalizedName trait', function (): void {
    expect(QualificationGrade::class)
        ->toUseTrait(HasLocalizedName::class);
});

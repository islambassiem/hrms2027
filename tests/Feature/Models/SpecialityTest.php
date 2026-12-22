<?php

use App\Concerns\HasLocalizedName;
use App\Models\Speciality;
use App\Models\SpecialityCategory;

it('users HasLocalizedName trait', function (): void {
    expect(Speciality::class)
        ->toUseTrait(HasLocalizedName::class);
});

it('belongs to a speciality category', function (): void {
    $category = SpecialityCategory::factory()->create();
    $speciality = Speciality::factory()->create([
        'category_id' => $category->id,
    ]);

    expect($speciality->category)
        ->toBeInstanceOf(SpecialityCategory::class)
        ->and($speciality->category_id)->toBe($category->id);
});

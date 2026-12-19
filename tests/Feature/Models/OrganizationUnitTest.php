<?php

use App\Concerns\HasLocalizedName;
use App\Enums\OrganizationalUnitTypeEnum;
use App\Models\OrganizationalUnit;

it('users HasLocalizedName trait', function (): void {
    expect(OrganizationalUnit::class)
        ->toUseTrait(HasLocalizedName::class);
});

it('belongs to a parent organizational unit', function (): void {
    $parent = OrganizationalUnit::factory()->create();

    $child = OrganizationalUnit::factory()
        ->for($parent, 'parent')
        ->create();

    expect($child->parent)
        ->toBeInstanceOf(OrganizationalUnit::class)
        ->id->toBe($parent->id);
});

it('can exist without a parent organizational unit', function (): void {
    $unit = OrganizationalUnit::factory()->create([
        'parent_id' => null,
    ]);

    expect($unit->parent)->toBeNull();
});

it('has many children organizational units', function (): void {
    $parent = OrganizationalUnit::factory()->create();

    $children = OrganizationalUnit::factory()
        ->count(3)
        ->for($parent, 'parent')
        ->create();

    expect($parent->children)
        ->toHaveCount(3)
        ->each->toBeInstanceOf(OrganizationalUnit::class);
});

it('casts the type attribute to an organizational unit type enum', function (): void {
    $unit = OrganizationalUnit::factory()->create([
        'type' => OrganizationalUnitTypeEnum::DEPARTMENT,
    ]);

    expect($unit->type)
        ->toBe(OrganizationalUnitTypeEnum::DEPARTMENT);
});

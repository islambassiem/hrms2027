<?php

use App\Actions\Tables\OrganizationalUnit\CreateOrganizationalUnitAction;
use App\Actions\Tables\OrganizationalUnit\DeleteOrganizationalUnitAction;
use App\Actions\Tables\OrganizationalUnit\UpdateOrganizationalUnitAction;
use App\Data\OrganizationalUnitData;
use App\Exceptions\ModelInUseException;
use App\Models\OrganizationalUnit;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseMissing;

it('creates an organizational unit model', function (): void {
    $payload = OrganizationalUnit::factory()->make();

    $created = resolve(CreateOrganizationalUnitAction::class, [
        'data' => OrganizationalUnitData::from($payload),
    ])->handle();

    expect($created)
        ->toBeInstanceOf(OrganizationalUnit::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());

    assertDatabaseCount('organizational_units', 1);
});

it('fails to create an organizational unit model when required fields are missing', function (array $overrides): void {
    $gender = OrganizationalUnit::factory()->make($overrides);

    expect(fn () => resolve(CreateOrganizationalUnitAction::class, [
        'data' => OrganizationalUnitData::from($gender),
    ])->handle())->toThrow(ValidationException::class);

})->with('missing required organizational unit fields');

it('updates a gender model', function (): void {
    $unit = OrganizationalUnit::factory()->create();
    $payload = OrganizationalUnit::factory()->make();

    $updated = resolve(UpdateOrganizationalUnitAction::class, [
        'data' => OrganizationalUnitData::from($payload),
        'unit' => $unit,
    ])->handle();

    expect($updated)
        ->toBeInstanceOf(OrganizationalUnit::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());

    assertDatabaseCount('organizational_units', 1);
});

it('fails to update a organizational unit model when required fields are missing', function (array $overrides): void {
    $unit = OrganizationalUnit::factory()->make($overrides);

    expect(fn () => resolve(UpdateOrganizationalUnitAction::class, [
        'data' => OrganizationalUnitData::from($unit),
        'unit' => OrganizationalUnit::factory()->create(),
    ])->handle())->toThrow(ValidationException::class);

})->with('missing required organizational unit fields');

it('deletes a gender model', function (): void {
    $unit = OrganizationalUnit::factory()->create();

    resolve(DeleteOrganizationalUnitAction::class, [
        'unit' => $unit,
    ])->handle();

    assertDatabaseMissing('organizational_units', [
        'id' => $unit->id,
    ]);
});

it('fails to delete a gender model when it is referenced', function (): void {
    Schema::create('temporary_organizational_unit_references', function (Blueprint $table): void {
        $table->id();
        $table->foreignId('organizational_unit_id')->constrained('organizational_units');
    });

    try {
        $unit = OrganizationalUnit::factory()->create();

        DB::table('temporary_organizational_unit_references')->insert([
            'organizational_unit_id' => $unit->id,
        ]);

        expect(fn () => resolve(DeleteOrganizationalUnitAction::class, [
            'unit' => $unit,
        ])->handle())->toThrow(ModelInUseException::class);
    } finally {
        Schema::dropIfExists('temporary_organizational_unit_references');
    }
});

dataset('missing required organizational unit fields', [
    'missing English name' => [['name_en' => null]],
    'very short English name' => [['name_en' => str_repeat('a', 1)]],
    'very long English name' => [['name_en' => str_repeat('a', 151)]],
    'missing Arabic name' => [['name_ar' => null]],
    'very short Arabic name' => [['name_ar' => str_repeat('a', 1)]],
    'very long Arabic name' => [['name_ar' => str_repeat('a', 151)]],
    'parent_id does not exist' => [['parent_id' => 999]],
    'head_id is not integer' => [['head_id' => 'a']], // TODO add the test for head_id to exist in employees table
]);

<?php

use App\Actions\Tables\Designation\CreateDesignationAction;
use App\Actions\Tables\Designation\DeleteDesignationAction;
use App\Actions\Tables\Designation\UpdateDesignationAction;
use App\Data\DesignationData;
use App\Exceptions\ModelInUseException;
use App\Models\Designation;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseMissing;

it('creates a designation model', function (): void {
    $payload = Designation::factory()->make();

    $created = resolve(CreateDesignationAction::class, [
        'data' => DesignationData::from($payload),
    ])->handle();

    expect($created)
        ->toBeInstanceOf(Designation::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());

    assertDatabaseCount('designations', 1);
});

it('fails to create a designation model when required fields are missing', function (array $overrides): void {
    $designation = Designation::factory()->make($overrides);

    expect(fn () => resolve(CreateDesignationAction::class, [
        'data' => DesignationData::from($designation),
    ])->handle())->toThrow(ValidationException::class);

})->with('missing required designation fields');

it('updates a designation model', function (): void {
    $designation = Designation::factory()->create();
    $payload = Designation::factory()->make();

    $updated = resolve(UpdateDesignationAction::class, [
        'data' => DesignationData::from($payload),
        'designation' => $designation,
    ])->handle();

    expect($updated)
        ->toBeInstanceOf(Designation::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());

    assertDatabaseCount('designations', 1);
});

it('fails to update a gender model when required fields are missing', function (array $overrides): void {
    $designation = Designation::factory()->make($overrides);

    expect(fn () => resolve(UpdateDesignationAction::class, [
        'data' => DesignationData::from($designation),
        'designation' => Designation::factory()->create(),
    ])->handle())->toThrow(ValidationException::class);

})->with('missing required designation fields');

it('deletes a designation model', function (): void {
    $gender = Designation::factory()->create();

    resolve(DeleteDesignationAction::class, [
        'gender' => $gender,
    ])->handle();

    assertDatabaseMissing('genders', [
        'id' => $gender->id,
    ]);
});

it('fails to delete a gender model when it is referenced', function (): void {
    Schema::create('temporary_designation_references', function (Blueprint $table): void {
        $table->id();
        $table->foreignId('designation_id')->constrained('designations');
    });

    try {
        $designation = Designation::factory()->create();

        DB::table('temporary_designation_references')->insert([
            'designation_id' => $designation->id,
        ]);

        expect(fn () => resolve(DeleteDesignationAction::class, [
            'designation' => $designation,
        ])->handle())->toThrow(ModelInUseException::class);
    } finally {
        Schema::dropIfExists('temporary_designation_references');
    }
});

dataset('missing required designation fields', [
    ...invalidString('name_en'),
    ...invalidString('name_ar'),
]);

<?php

use App\Actions\Tables\Speciality\CreateSpecialityAction;
use App\Actions\Tables\Speciality\DeleteSpecialityAction;
use App\Actions\Tables\Speciality\UpdateSpecialityAction;
use App\Data\SpecialityData;
use App\Exceptions\ModelInUseException;
use App\Models\Speciality;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseMissing;

it('creates a speciality model', function (): void {
    $payload = Speciality::factory()->make();

    $created = resolve(CreateSpecialityAction::class, [
        'data' => SpecialityData::from($payload),
    ])->handle();

    expect($created)
        ->toBeInstanceOf(Speciality::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());

    assertDatabaseCount('specialities', 1);
});

it('fails to create a speciality model when required fields are missing', function (array $overrides): void {
    $payload = Speciality::factory()->make($overrides);

    expect(fn () => resolve(CreateSpecialityAction::class, [
        'data' => SpecialityData::from($payload),
    ])->handle())->toThrow(ValidationException::class);

})->with('missing required speciality fields');

it('updates a speciality model', function (): void {
    $speciality = Speciality::factory()->create();
    $payload = Speciality::factory()->make();

    $updated = resolve(UpdateSpecialityAction::class, [
        'data' => SpecialityData::from($payload),
        'speciality' => $speciality,
    ])->handle();

    expect($updated)
        ->toBeInstanceOf(Speciality::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());

    assertDatabaseCount('specialities', 1);
});

it('fails to update a speciality model when required fields are missing', function (array $overrides): void {
    $speciality = Speciality::factory()->make($overrides);

    expect(fn () => resolve(UpdateSpecialityAction::class, [
        'data' => SpecialityData::from($speciality),
        'spec$speciality' => Speciality::factory()->create(),
    ])->handle())->toThrow(ValidationException::class);

})->with('missing required speciality fields');

it('deletes a speciality model', function (): void {
    $speciality = Speciality::factory()->create();

    resolve(DeleteSpecialityAction::class, [
        'speciality' => $speciality,
    ])->handle();

    assertDatabaseMissing('specialities', [
        'id' => $speciality->id,
    ]);
});

it('fails to delete a speciality category model when it is referenced', function (): void {
    Schema::create('temporary_speciality_references', function (Blueprint $table): void {
        $table->id();
        $table->foreignId('speciality_id')->constrained('specialities');
    });

    try {
        $speciality = Speciality::factory()->create();

        DB::table('temporary_speciality_references')->insert([
            'speciality_id' => $speciality->id,
        ]);

        expect(fn () => resolve(DeleteSpecialityAction::class, [
            'speciality' => $speciality,
        ])->handle())->toThrow(ModelInUseException::class);
    } finally {
        Schema::dropIfExists('temporary_speciality_references');
    }
});

dataset('missing required speciality fields', [
    'missing English name' => [['name_en' => null]],
    'very short English name' => [['name_en' => str_repeat('a', 1)]],
    'very long English name' => [['name_en' => str_repeat('a', 256)]],
    'missing Arabic name' => [['name_ar' => null]],
    'very short Arabic name' => [['name_ar' => str_repeat('a', 1)]],
    'very long Arabic name' => [['name_ar' => str_repeat('a', 256)]],
    'category_id is nulll' => [['category_id' => null]],
    'category_id does not exist' => [['category_id' => PHP_INT_MAX]],
]);

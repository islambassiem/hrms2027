<?php

use App\Actions\Tables\Gender\CreateGenderAction;
use App\Actions\Tables\Gender\DeleteGenderAction;
use App\Actions\Tables\Gender\UpdateGenderAction;
use App\Data\GenderData;
use App\Exceptions\ModelInUseException;
use App\Models\Gender;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseMissing;

it('creates a gender model', function (): void {
    $payload = Gender::factory()->make();

    $created = resolve(CreateGenderAction::class, [
        'data' => GenderData::from($payload),
    ])->handle();

    expect($created)
        ->toBeInstanceOf(Gender::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());

    assertDatabaseCount('genders', 1);
});

it('fails to create a gender model when required fields are missing', function (array $overrides): void {
    $gender = Gender::factory()->make($overrides);

    expect(fn () => resolve(CreateGenderAction::class, [
        'data' => GenderData::from($gender),
    ])->handle())->toThrow(ValidationException::class);

})->with('missing required gender fields');

it('updates a gender model', function (): void {
    $gender = Gender::factory()->create();
    $payload = Gender::factory()->make();

    $updated = resolve(UpdateGenderAction::class, [
        'data' => GenderData::from($payload),
        'gender' => $gender,
    ])->handle();

    expect($updated)
        ->toBeInstanceOf(Gender::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());

    assertDatabaseCount('genders', 1);
});

it('fails to update a gender model when required fields are missing', function (array $overrides): void {
    $gender = Gender::factory()->make($overrides);

    expect(fn () => resolve(UpdateGenderAction::class, [
        'data' => GenderData::from($gender),
        'gender' => Gender::factory()->create(),
    ])->handle())->toThrow(ValidationException::class);

})->with('missing required gender fields');

it('deletes a gender model', function (): void {
    $gender = Gender::factory()->create();

    resolve(DeleteGenderAction::class, [
        'gender' => $gender,
    ])->handle();

    assertDatabaseMissing('genders', [
        'id' => $gender->id,
    ]);
});

it('fails to delete a gender model when it is referenced', function (): void {
    Schema::create('temporary_gender_references', function (Blueprint $table): void {
        $table->id();
        $table->foreignId('gender_id')->constrained('genders');
    });

    try {
        $gender = Gender::factory()->create();

        DB::table('temporary_gender_references')->insert([
            'gender_id' => $gender->id,
        ]);

        expect(fn () => resolve(DeleteGenderAction::class, [
            'gender' => $gender,
        ])->handle())->toThrow(ModelInUseException::class);
    } finally {
        Schema::dropIfExists('temporary_gender_references');
    }
});

dataset('missing required gender fields', [
    'missing English name' => [['name_en' => null]],
    'very short English name' => [['name_en' => str_repeat('a', 1)]],
    'very long English name' => [['name_en' => str_repeat('a', 101)]],
    'missing Arabic name' => [['name_ar' => null]],
    'very short Arabic name' => [['name_ar' => str_repeat('a', 1)]],
    'very long Arabic name' => [['name_ar' => str_repeat('a', 101)]],
]);

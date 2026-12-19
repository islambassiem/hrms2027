<?php

use App\Actions\Tables\Religion\CreateReligionAction;
use App\Actions\Tables\Religion\DeleteReligionAction;
use App\Actions\Tables\Religion\UpdateReligionAction;
use App\Data\ReligionData;
use App\Exceptions\ModelInUseException;
use App\Models\Religion;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseMissing;

it('creates a religion model', function (): void {
    $payload = Religion::factory()->make();

    $created = resolve(CreateReligionAction::class, [
        'data' => ReligionData::from($payload),
    ])->handle();

    expect($created)
        ->toBeInstanceOf(Religion::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());

    assertDatabaseCount('religions', 1);
});

it('fails to create a religion model when required fields are missing', function (array $overrides): void {
    $religion = Religion::factory()->make($overrides);

    expect(fn () => resolve(CreateReligionAction::class, [
        'data' => ReligionData::from($religion),
    ])->handle())->toThrow(ValidationException::class);

})->with('missing required religion fields');

it('updates a religion model', function (): void {
    $religion = Religion::factory()->create();
    $payload = Religion::factory()->make();

    $updated = resolve(UpdateReligionAction::class, [
        'data' => ReligionData::from($payload),
        'religion' => $religion,
    ])->handle();

    expect($updated)
        ->toBeInstanceOf(Religion::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());

    assertDatabaseCount('religions', 1);
});

it('fails to update a religion model when required fields are missing', function (array $overrides): void {
    $religion = Religion::factory()->make($overrides);

    expect(fn () => resolve(UpdateReligionAction::class, [
        'data' => ReligionData::from($religion),
        'religion' => Religion::factory()->create(),
    ])->handle())->toThrow(ValidationException::class);

})->with('missing required religion fields');

it('deletes a religion model', function (): void {
    $religion = Religion::factory()->create();

    resolve(DeleteReligionAction::class, [
        'religion' => $religion,
    ])->handle();

    assertDatabaseMissing('genders', [
        'id' => $religion->id,
    ]);
});

it('fails to delete a religion model when it is referenced', function (): void {
    Schema::create('temporary_religion_references', function (Blueprint $table): void {
        $table->id();
        $table->foreignId('religion_id')->constrained('religions');
    });

    try {
        $religion = Religion::factory()->create();

        DB::table('temporary_religion_references')->insert([
            'religion_id' => $religion->id,
        ]);

        expect(fn () => resolve(DeleteReligionAction::class, [
            'religion' => $religion,
        ])->handle())->toThrow(ModelInUseException::class);
    } finally {
        Schema::dropIfExists('temporary_religion_references');
    }
});

dataset('missing required religion fields', [
    'missing English name' => [['name_en' => null]],
    'very short English name' => [['name_en' => str_repeat('a', 1)]],
    'very long English name' => [['name_en' => str_repeat('a', 101)]],
    'missing Arabic name' => [['name_ar' => null]],
    'very short Arabic name' => [['name_ar' => str_repeat('a', 1)]],
    'very long Arabic name' => [['name_ar' => str_repeat('a', 101)]],
]);

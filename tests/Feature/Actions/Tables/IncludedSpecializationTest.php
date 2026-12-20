<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use App\Actions\Tables\IncludedSpecialization\CreateIncludedSpecializationAction;
use App\Actions\Tables\IncludedSpecialization\DeleteIncludedSpecializationAction;
use App\Actions\Tables\IncludedSpecialization\UpdateIncludedSpecializationAction;
use App\Data\IncludedSpecializationData;
use App\Exceptions\ModelInUseException;
use App\Models\IncludedSpecialization;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Validation\ValidationException;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseMissing;

it('creates an inclueded specialization model', function (): void {
    $payload = IncludedSpecialization::factory()->make();

    $created = resolve(CreateIncludedSpecializationAction::class, [
        'data' => IncludedSpecializationData::from($payload),
    ])->handle();

    expect($created)
        ->toBeInstanceOf(IncludedSpecialization::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());

    assertDatabaseCount('included_specializations', 1);
});

it('fails to create an inclueded specialization model with invalid inputs', function (array $overrides): void {
    $payload = IncludedSpecialization::factory()->make($overrides);

    expect(fn () => resolve(CreateIncludedSpecializationAction::class, [
        'data' => IncludedSpecializationData::from($payload),
    ])->handle())->toThrow(ValidationException::class);
})->with('invalid included specialization data');

it('updates an included specialization model', function (): void {
    $specialization = IncludedSpecialization::factory()->create();
    $payload = IncludedSpecialization::factory()->make();

    $updated = resolve(UpdateIncludedSpecializationAction::class, [
        'data' => IncludedSpecializationData::from($payload),
        'specialization' => $specialization,
    ])->handle();

    expect($updated)
        ->toBeInstanceOf(IncludedSpecialization::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());
});

it('fails to update inclueded specialization with invalid input', function (array $overrides): void {
    $specialization = IncludedSpecialization::factory()->make($overrides);

    expect(fn () => resolve(UpdateIncludedSpecializationAction::class, [
        'data' => IncludedSpecializationData::from($specialization),
        'specialization' => IncludedSpecialization::factory()->create(),
    ])->handle())->toThrow(ValidationException::class);
})->with('invalid included specialization data');

it('deletes an included specialization model', function (): void {
    $specialization = IncludedSpecialization::factory()->create();

    resolve(DeleteIncludedSpecializationAction::class, [
        'specilaization' => $specialization,
    ])->handle();

    assertDatabaseMissing('genders', [
        'id' => $specialization->id,
    ]);
});

it('fails to delete a gender model when it is referenced', function (): void {
    Schema::create('temporary_included_sepcialozations_references', function (Blueprint $table): void {
        $table->id();
        $table->foreignId('included_specialization_id')->constrained('included_specializations');
    });

    try {
        $specilaization = IncludedSpecialization::factory()->create();

        DB::table('temporary_included_sepcialozations_references')->insert([
            'included_specialization_id' => $specilaization->id,
        ]);

        expect(fn () => resolve(DeleteIncludedSpecializationAction::class, [
            'specilaization' => $specilaization,
        ])->handle())->toThrow(ModelInUseException::class);
    } finally {
        Schema::dropIfExists('temporary_included_sepcialozations_references');
    }
});

dataset('invalid included specialization data', [
    'missing English name' => [['name_en' => null]],
    'very short English name' => [['name_en' => str_repeat('a', 1)]],
    'very long English name' => [['name_en' => str_repeat('a', 101)]],
    'missing Arabic name' => [['name_ar' => null]],
    'very short Arabic name' => [['name_ar' => str_repeat('a', 1)]],
    'very long Arabic name' => [['name_ar' => str_repeat('a', 101)]],
]);

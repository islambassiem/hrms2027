<?php

use App\Actions\Tables\GpaType\CreateGpaTypeAction;
use App\Actions\Tables\GpaType\DeleteGpaTypeAction;
use App\Actions\Tables\GpaType\UpdateGpaTypeAction;
use App\Data\GpaTypeData;
use App\Exceptions\ModelInUseException;
use App\Models\GpaType;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseMissing;

it('creates a gpa type model', function (): void {
    $payload = GpaType::factory()->make();

    $created = resolve(CreateGpaTypeAction::class, [
        'data' => GpaTypeData::from($payload),
    ])->handle();

    expect($created)
        ->toBeInstanceOf(GpaType::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());

    assertDatabaseCount('gpa_types', 1);
});

it('fails to create a gpa type model when required fields are missing', function (array $overrides): void {
    $payload = GpaType::factory()->make($overrides);

    expect(fn () => resolve(CreateGpaTypeAction::class, [
        'data' => GpaTypeData::from($payload),
    ])->handle())->toThrow(ValidationException::class);

})->with('missing required gpa type fields');

it('updates a gpa type grade model', function (): void {
    $type = GpaType::factory()->create();
    $payload = GpaType::factory()->make();

    $updated = resolve(UpdateGpaTypeAction::class, [
        'data' => GpaTypeData::from($payload),
        'type' => $type,
    ])->handle();

    expect($updated)
        ->toBeInstanceOf(GpaType::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());

    assertDatabaseCount('gpa_types', 1);
});

it('fails to update a gpa type model when required fields are missing', function (array $overrides): void {
    $grade = GpaType::factory()->make($overrides);

    expect(fn () => resolve(UpdateGpaTypeAction::class, [
        'data' => GpaTypeData::from($grade),
        'type' => GpaType::factory()->create(),
    ])->handle())->toThrow(ValidationException::class);

})->with('missing required gpa type fields');

it('deletes a gpa type  model', function (): void {
    $type = GpaType::factory()->create();

    resolve(DeleteGpaTypeAction::class, [
        'type' => $type,
    ])->handle();

    assertDatabaseMissing('qualification_grades', [
        'id' => $type->id,
    ]);
});

it('fails to delete a gender model when it is referenced', function (): void {
    Schema::create('temporary_gpa_type_references', function (Blueprint $table): void {
        $table->id();
        $table->foreignId('type_id')->constrained('gpa_types');
    });

    try {
        $type = GpaType::factory()->create();

        DB::table('temporary_gpa_type_references')->insert([
            'type_id' => $type->id,
        ]);

        expect(fn () => resolve(DeleteGpaTypeAction::class, [
            'type' => $type,
        ])->handle())->toThrow(ModelInUseException::class);
    } finally {
        Schema::dropIfExists('temporary_gpa_type_references');
    }
});

dataset('missing required gpa type fields', [
    ...invalidString('name_en'),
    ...invalidString('name_ar'),
]);

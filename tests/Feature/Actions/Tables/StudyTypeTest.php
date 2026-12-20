<?php

use App\Actions\Tables\StudyType\CreateStudyTypeAction;
use App\Actions\Tables\StudyType\DeleteStudyTypeAction;
use App\Actions\Tables\StudyType\UpdateStudyTypeAction;
use App\Data\StudyTypeData;
use App\Exceptions\ModelInUseException;
use App\Models\StudyType;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseMissing;

it('creates a study type model', function (): void {
    $payload = StudyType::factory()->make();

    $created = resolve(CreateStudyTypeAction::class, [
        'data' => StudyTypeData::from($payload),
    ])->handle();

    expect($created)
        ->toBeInstanceOf(StudyType::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());

    assertDatabaseCount('study_types', 1);
});

it('fails to create a study type model when required fields are missing', function (array $overrides): void {
    $payload = StudyType::factory()->make($overrides);

    expect(fn () => resolve(CreateStudyTypeAction::class, [
        'data' => StudyTypeData::from($payload),
    ])->handle())->toThrow(ValidationException::class);

})->with('missing required study type fields');

it('updates a study type model', function (): void {
    $type = StudyType::factory()->create();
    $payload = StudyType::factory()->make();

    $updated = resolve(UpdateStudyTypeAction::class, [
        'data' => StudyTypeData::from($payload),
        'type' => $type,
    ])->handle();

    expect($updated)
        ->toBeInstanceOf(StudyType::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());

    assertDatabaseCount('study_types', 1);
});

it('fails to update a study type model when required fields are missing', function (array $overrides): void {
    $type = StudyType::factory()->make($overrides);

    expect(fn () => resolve(UpdateStudyTypeAction::class, [
        'data' => StudyTypeData::from($type),
        'gender' => StudyType::factory()->create(),
    ])->handle())->toThrow(ValidationException::class);

})->with('missing required study type fields');

it('deletes a study type model', function (): void {
    $type = StudyType::factory()->create();

    resolve(DeleteStudyTypeAction::class, [
        'type' => $type,
    ])->handle();

    assertDatabaseMissing('study_types', [
        'id' => $type->id,
    ]);
});

it('fails to delete a gender model when it is referenced', function (): void {
    Schema::create('temporary_qualification_grade_references', function (Blueprint $table): void {
        $table->id();
        $table->foreignId('type_id')->constrained('study_types');
    });

    try {
        $type = StudyType::factory()->create();

        DB::table('temporary_qualification_grade_references')->insert([
            'type_id' => $type->id,
        ]);

        expect(fn () => resolve(DeleteStudyTypeAction::class, [
            'type' => $type,
        ])->handle())->toThrow(ModelInUseException::class);
    } finally {
        Schema::dropIfExists('temporary_qualification_grade_references');
    }
});

dataset('missing required study type fields', [
    'missing English name' => [['name_en' => null]],
    'very short English name' => [['name_en' => str_repeat('a', 1)]],
    'very long English name' => [['name_en' => str_repeat('a', 101)]],
    'missing Arabic name' => [['name_ar' => null]],
    'very short Arabic name' => [['name_ar' => str_repeat('a', 1)]],
    'very long Arabic name' => [['name_ar' => str_repeat('a', 101)]],
]);

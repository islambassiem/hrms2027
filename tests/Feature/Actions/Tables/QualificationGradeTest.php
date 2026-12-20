<?php

use App\Actions\Tables\QualificationGrade\CreateQualificationGradeAction;
use App\Actions\Tables\QualificationGrade\DeleteQualificationGradeAction;
use App\Actions\Tables\QualificationGrade\UpdateQualificationGradeAction;
use App\Data\QualificationGradeData;
use App\Exceptions\ModelInUseException;
use App\Models\QualificationGrade;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseMissing;

it('creates a qualification grade model', function (): void {
    $payload = QualificationGrade::factory()->make();

    $created = resolve(CreateQualificationGradeAction::class, [
        'data' => QualificationGradeData::from($payload),
    ])->handle();

    expect($created)
        ->toBeInstanceOf(QualificationGrade::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());

    assertDatabaseCount('qualification_grades', 1);
});

it('fails to create a qualification grade model when required fields are missing', function (array $overrides): void {
    $payload = QualificationGrade::factory()->make($overrides);

    expect(fn () => resolve(CreateQualificationGradeAction::class, [
        'data' => QualificationGradeData::from($payload),
    ])->handle())->toThrow(ValidationException::class);

})->with('missing required qualification grade fields');

it('updates a qualification grade model', function (): void {
    $grade = QualificationGrade::factory()->create();
    $payload = QualificationGrade::factory()->make();

    $updated = resolve(UpdateQualificationGradeAction::class, [
        'data' => QualificationGradeData::from($payload),
        'grade' => $grade,
    ])->handle();

    expect($updated)
        ->toBeInstanceOf(QualificationGrade::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());

    assertDatabaseCount('qualification_grades', 1);
});

it('fails to update a qualification grade model when required fields are missing', function (array $overrides): void {
    $grade = QualificationGrade::factory()->make($overrides);

    expect(fn () => resolve(UpdateQualificationGradeAction::class, [
        'data' => QualificationGradeData::from($grade),
        'gender' => QualificationGrade::factory()->create(),
    ])->handle())->toThrow(ValidationException::class);

})->with('missing required qualification grade fields');

it('deletes a qualification grade model', function (): void {
    $grade = QualificationGrade::factory()->create();

    resolve(DeleteQualificationGradeAction::class, [
        'grade' => $grade,
    ])->handle();

    assertDatabaseMissing('qualification_grades', [
        'id' => $grade->id,
    ]);
});

it('fails to delete a gender model when it is referenced', function (): void {
    Schema::create('temporary_qualification_grade_references', function (Blueprint $table): void {
        $table->id();
        $table->foreignId('grade_id')->constrained('qualification_grades');
    });

    try {
        $grade = QualificationGrade::factory()->create();

        DB::table('temporary_qualification_grade_references')->insert([
            'grade_id' => $grade->id,
        ]);

        expect(fn () => resolve(DeleteQualificationGradeAction::class, [
            'grade' => $grade,
        ])->handle())->toThrow(ModelInUseException::class);
    } finally {
        Schema::dropIfExists('temporary_qualification_grade_references');
    }
});

dataset('missing required qualification grade fields', [
    'missing English name' => [['name_en' => null]],
    'very short English name' => [['name_en' => str_repeat('a', 1)]],
    'very long English name' => [['name_en' => str_repeat('a', 101)]],
    'missing Arabic name' => [['name_ar' => null]],
    'very short Arabic name' => [['name_ar' => str_repeat('a', 1)]],
    'very long Arabic name' => [['name_ar' => str_repeat('a', 101)]],
]);

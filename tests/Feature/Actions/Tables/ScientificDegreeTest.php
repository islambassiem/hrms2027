<?php

use App\Actions\Tables\ScientificDegree\CreateScientificDegreeAction;
use App\Actions\Tables\ScientificDegree\DeleteScientificDegreeAction;
use App\Actions\Tables\ScientificDegree\UpdateScientificDegreeAction;
use App\Data\ScientificDegreeData;
use App\Exceptions\ModelInUseException;
use App\Models\ScientificDegree;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseMissing;

it('creates a scientific degree model', function (): void {
    $payload = ScientificDegree::factory()->make();

    $created = resolve(CreateScientificDegreeAction::class, [
        'data' => ScientificDegreeData::from($payload),
    ])->handle();

    expect($created)
        ->toBeInstanceOf(ScientificDegree::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());

    assertDatabaseCount('scientific_degrees', 1);
});

it('fails to create a scientific degree model when required fields are missing', function (array $overrides): void {
    $degree = ScientificDegree::factory()->make($overrides);

    expect(fn () => resolve(CreateScientificDegreeAction::class, [
        'data' => ScientificDegreeData::from($degree),
    ])->handle())->toThrow(ValidationException::class);

})->with('missing required scientific degree fields');

it('updates a scientific degree model', function (): void {
    $degree = ScientificDegree::factory()->create();
    $payload = ScientificDegree::factory()->make();

    $updated = resolve(UpdateScientificDegreeAction::class, [
        'data' => ScientificDegreeData::from($payload),
        'degree' => $degree,
    ])->handle();

    expect($updated)
        ->toBeInstanceOf(ScientificDegree::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());

    assertDatabaseCount('scientific_degrees', 1);
});

it('fails to update with invalid inputs', function (array $overrides): void {
    $payload = ScientificDegree::factory()->make($overrides);

    expect(fn () => resolve(UpdateScientificDegreeAction::class, [
        'data' => ScientificDegreeData::from($payload),
        'degree' => ScientificDegree::factory()->create(),
    ])->handle())->toThrow(ValidationException::class);
})->with('missing required scientific degree fields');

it('deletes a scientific degree model', function (): void {
    $degree = ScientificDegree::factory()->create();

    resolve(DeleteScientificDegreeAction::class, [
        'degree' => $degree,
    ])->handle();

    assertDatabaseMissing('scientific_degrees', [
        'id' => $degree->id,
    ]);
});

it('fails to delete a gender model when it is referenced', function (): void {
    Schema::create('temporary_scientific_degree_references', function (Blueprint $table): void {
        $table->id();
        $table->foreignId('scientific_degree_id')->constrained('scientific_degrees');
    });

    try {
        $degree = ScientificDegree::factory()->create();

        DB::table('temporary_scientific_degree_references')->insert([
            'scientific_degree_id' => $degree->id,
        ]);

        expect(fn () => resolve(DeleteScientificDegreeAction::class, [
            'degree' => $degree,
        ])->handle())->toThrow(ModelInUseException::class);
    } finally {
        Schema::dropIfExists('temporary_scientific_degree_references');
    }
});

dataset('missing required scientific degree fields', [
    'missing English name' => [['name_en' => null]],
    'very short English name' => [['name_en' => str_repeat('a', 1)]],
    'very long English name' => [['name_en' => str_repeat('a', 101)]],
    'missing Arabic name' => [['name_ar' => null]],
    'very short Arabic name' => [['name_ar' => str_repeat('a', 1)]],
    'very long Arabic name' => [['name_ar' => str_repeat('a', 101)]],
]);

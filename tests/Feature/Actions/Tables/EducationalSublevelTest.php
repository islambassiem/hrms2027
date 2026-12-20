<?php

use App\Actions\Tables\EducationalSublevel\CreateEducationalSublevelAction;
use App\Actions\Tables\EducationalSublevel\DeleteEducationalSublevelAction;
use App\Actions\Tables\EducationalSublevel\UpdateEducationalSublevelAction;
use App\Data\EducationalSublevelData;
use App\Exceptions\ModelInUseException;
use App\Models\EducationalSublevel;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseMissing;

it('creates an educational sublevel model', function (): void {
    $payload = EducationalSublevel::factory()->make();

    $created = resolve(CreateEducationalSublevelAction::class, [
        'data' => EducationalSublevelData::from($payload),
    ])->handle();

    expect($created)
        ->toBeInstanceOf(EducationalSublevel::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());

    assertDatabaseCount('educational_sublevels', 1);
});

it('fails to create a educational sublevel model when required fields are missing', function (array $overrides): void {
    $level = EducationalSublevel::factory()->make($overrides);

    expect(fn () => resolve(CreateEducationalSublevelAction::class, [
        'data' => EducationalSublevelData::from($level),
    ])->handle())->toThrow(ValidationException::class);

})->with('missing required educational sublevels fields');

it('updates an educational sublevel model', function (): void {
    $level = EducationalSublevel::factory()->create();
    $payload = EducationalSublevel::factory()->make();

    $updated = resolve(UpdateEducationalSublevelAction::class, [
        'data' => EducationalSublevelData::from($payload),
        'level' => $level,
    ])->handle();

    expect($updated)
        ->toBeInstanceOf(EducationalSublevel::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());

    assertDatabaseCount('educational_sublevels', 1);
});

it('fails to update educational sublevel with invalid inputs', function (array $overrides): void {
    $level = EducationalSublevel::factory()->make($overrides);

    expect(fn () => resolve(UpdateEducationalSublevelAction::class, [
        'data' => EducationalSublevelData::from($level),
        'gender' => EducationalSublevel::factory()->create(),
    ])->handle())->toThrow(ValidationException::class);
})->with('missing required educational sublevels fields');

it('deletes a educational sublevel model', function (): void {
    $level = EducationalSublevel::factory()->create();

    resolve(DeleteEducationalSublevelAction::class, [
        'level' => $level,
    ])->handle();

    assertDatabaseMissing('educational_sublevels', [
        'id' => $level->id,
    ]);
});

it('fails to delete an educational sublevel model when it is referenced', function (): void {
    Schema::create('temporary_educational_sublevel_references', function (Blueprint $table): void {
        $table->id();
        $table->foreignId('educational_sublevel_id')->constrained('educational_sublevels');
    });

    try {
        $level = EducationalSublevel::factory()->create();

        DB::table('temporary_educational_sublevel_references')->insert([
            'educational_sublevel_id' => $level->id,
        ]);

        expect(fn () => resolve(DeleteEducationalSublevelAction::class, [
            'level' => $level,
        ])->handle())->toThrow(ModelInUseException::class);
    } finally {
        Schema::dropIfExists('temporary_educational_sublevel_references');
    }
});

dataset('missing required educational sublevels fields', [
    'missing English name' => [['name_en' => null]],
    'very short English name' => [['name_en' => str_repeat('a', 1)]],
    'very long English name' => [['name_en' => str_repeat('a', 101)]],
    'missing Arabic name' => [['name_ar' => null]],
    'very short Arabic name' => [['name_ar' => str_repeat('a', 1)]],
    'very long Arabic name' => [['name_ar' => str_repeat('a', 101)]],
]);

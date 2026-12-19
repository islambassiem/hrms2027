<?php

use App\Actions\Tables\SpecialNeed\CreateSpecialNeedAction;
use App\Actions\Tables\SpecialNeed\DeleteSpecialNeedAction;
use App\Actions\Tables\SpecialNeed\UpdateSpecialNeedAction;
use App\Data\SpecialNeedData;
use App\Exceptions\ModelInUseException;
use App\Models\SpecialNeed;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseMissing;

it('creates a special need model', function (): void {
    $payload = SpecialNeed::factory()->make();

    $created = resolve(CreateSpecialNeedAction::class, [
        'data' => SpecialNeedData::from($payload),
    ])->handle();

    expect($created)
        ->toBeInstanceOf(SpecialNeed::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());

    assertDatabaseCount('special_needs', 1);
});

it('fails to create a special need model when required fields are missing', function (array $overrides): void {
    $gender = SpecialNeed::factory()->make($overrides);

    expect(fn () => resolve(CreateSpecialNeedAction::class, [
        'data' => SpecialNeedData::from($gender),
    ])->handle())->toThrow(ValidationException::class);

})->with('missing required special need fields');

it('updates a gender model', function (): void {
    $need = SpecialNeed::factory()->create();
    $payload = SpecialNeed::factory()->make();

    $updated = resolve(UpdateSpecialNeedAction::class, [
        'data' => SpecialNeedData::from($payload),
        'need' => $need,
    ])->handle();

    expect($updated)
        ->toBeInstanceOf(SpecialNeed::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());

    assertDatabaseCount('special_needs', 1);
});

it('fails to update a special need model when required fields are missing', function (array $overrides): void {
    $gender = SpecialNeed::factory()->make($overrides);

    expect(fn () => resolve(UpdateSpecialNeedAction::class, [
        'data' => SpecialNeedData::from($gender),
        'need' => SpecialNeed::factory()->create(),
    ])->handle())->toThrow(ValidationException::class);

})->with('missing required special need fields');

it('deletes a gender model', function (): void {
    $need = SpecialNeed::factory()->create();

    resolve(DeleteSpecialNeedAction::class, [
        'gender' => $need,
    ])->handle();

    assertDatabaseMissing('genders', [
        'id' => $need->id,
    ]);
});

it('fails to delete a gender model when it is referenced', function (): void {
    Schema::create('temporary_special_need_references', function (Blueprint $table): void {
        $table->id();
        $table->foreignId('special_need_id')->constrained('special_needs');
    });

    try {
        $need = SpecialNeed::factory()->create();

        DB::table('temporary_special_need_references')->insert([
            'special_need_id' => $need->id,
        ]);

        expect(fn () => resolve(DeleteSpecialNeedAction::class, [
            'need' => $need,
        ])->handle())->toThrow(ModelInUseException::class);
    } finally {
        Schema::dropIfExists('temporary_special_need_references');
    }
});

dataset('missing required special need fields', [
    'missing English name' => [['name_en' => null]],
    'very short English name' => [['name_en' => str_repeat('a', 1)]],
    'very long English name' => [['name_en' => str_repeat('a', 101)]],
    'missing Arabic name' => [['name_ar' => null]],
    'very short Arabic name' => [['name_ar' => str_repeat('a', 1)]],
    'very long Arabic name' => [['name_ar' => str_repeat('a', 101)]],
]);

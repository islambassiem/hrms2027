<?php

use App\Actions\Tables\SpecialityCategory\CreateSpecialityCategoryAction;
use App\Actions\Tables\SpecialityCategory\DeleteSpecialityCategoryAction;
use App\Actions\Tables\SpecialityCategory\UpdateSpecialityCategoryAction;
use App\Data\SpecialityCategoryData;
use App\Exceptions\ModelInUseException;
use App\Models\SpecialityCategory;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseMissing;

it('creates a speciality category model', function (): void {
    $payload = SpecialityCategory::factory()->make();

    $created = resolve(CreateSpecialityCategoryAction::class, [
        'data' => SpecialityCategoryData::from($payload),
    ])->handle();

    expect($created)
        ->toBeInstanceOf(SpecialityCategory::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());

    assertDatabaseCount('speciality_categories', 1);
});

it('fails to create a speciality category model when required fields are missing', function (array $overrides): void {
    $payload = SpecialityCategory::factory()->make($overrides);

    expect(fn () => resolve(CreateSpecialityCategoryAction::class, [
        'data' => SpecialityCategoryData::from($payload),
    ])->handle())->toThrow(ValidationException::class);

})->with('missing required speciality category fields');

it('updates a speciality category grade model', function (): void {
    $category = SpecialityCategory::factory()->create();
    $payload = SpecialityCategory::factory()->make();

    $updated = resolve(UpdateSpecialityCategoryAction::class, [
        'data' => SpecialityCategoryData::from($payload),
        'category' => $category,
    ])->handle();

    expect($updated)
        ->toBeInstanceOf(SpecialityCategory::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());

    assertDatabaseCount('speciality_categories', 1);
});

it('fails to update a qualification grade model when required fields are missing', function (array $overrides): void {
    $category = SpecialityCategory::factory()->make($overrides);

    expect(fn () => resolve(UpdateSpecialityCategoryAction::class, [
        'data' => SpecialityCategoryData::from($category),
        'category' => SpecialityCategory::factory()->create(),
    ])->handle())->toThrow(ValidationException::class);

})->with('missing required speciality category fields');

it('deletes a speciality category model', function (): void {
    $category = SpecialityCategory::factory()->create();

    resolve(DeleteSpecialityCategoryAction::class, [
        'category' => $category,
    ])->handle();

    assertDatabaseMissing('speciality_categories', [
        'id' => $category->id,
    ]);
});

it('fails to delete a speciality category model when it is referenced', function (): void {
    Schema::create('temporary_category_speciality_references', function (Blueprint $table): void {
        $table->id();
        $table->foreignId('category_id')->constrained('speciality_categories');
    });

    try {
        $category = SpecialityCategory::factory()->create();

        DB::table('temporary_category_speciality_references')->insert([
            'category_id' => $category->id,
        ]);

        expect(fn () => resolve(DeleteSpecialityCategoryAction::class, [
            'category' => $category,
        ])->handle())->toThrow(ModelInUseException::class);
    } finally {
        Schema::dropIfExists('temporary_category_speciality_references');
    }
});

dataset('missing required speciality category fields', [
    'missing English name' => [['name_en' => null]],
    'very short English name' => [['name_en' => str_repeat('a', 1)]],
    'very long English name' => [['name_en' => str_repeat('a', 101)]],
    'missing Arabic name' => [['name_ar' => null]],
    'very short Arabic name' => [['name_ar' => str_repeat('a', 1)]],
    'very long Arabic name' => [['name_ar' => str_repeat('a', 101)]],
]);

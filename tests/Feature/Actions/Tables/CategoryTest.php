<?php

use App\Actions\Tables\Category\CreateCategoryAction;
use App\Actions\Tables\Category\DeleteCategoryAction;
use App\Actions\Tables\Category\UpdateCategoryAction;
use App\Data\CategoryData;
use App\Exceptions\ModelInUseException;
use App\Models\Category;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseMissing;

it('creates a category model', function (): void {
    $payload = Category::factory()->make();

    $created = resolve(CreateCategoryAction::class, [
        'data' => CategoryData::from($payload),
    ])->handle();

    expect($created)
        ->toBeInstanceOf(Category::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());

    assertDatabaseCount('categories', 1);
});

it('fails to create a category model when required fields are missing', function (array $overrides): void {
    $gender = Category::factory()->make($overrides);

    expect(fn () => resolve(CreateCategoryAction::class, [
        'data' => CategoryData::from($gender),
    ])->handle())->toThrow(ValidationException::class);

})->with('missing required category fields');

it('updates a category model', function (): void {
    $category = Category::factory()->create();
    $payload = Category::factory()->make();

    $updated = resolve(UpdateCategoryAction::class, [
        'data' => CategoryData::from($payload),
        'category' => $category,
    ])->handle();

    expect($updated)
        ->toBeInstanceOf(Category::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());

    assertDatabaseCount('categories', 1);
});

it('fails to update a category model when required fields are missing', function (array $overrides): void {
    $category = Category::factory()->make($overrides);

    expect(fn () => resolve(UpdateCategoryAction::class, [
        'data' => CategoryData::from($category),
        'category' => Category::factory()->create(),
    ])->handle())->toThrow(ValidationException::class);

})->with('missing required category fields');

it('deletes a category model', function (): void {
    $gender = Category::factory()->create();

    resolve(DeleteCategoryAction::class, [
        'gender' => $gender,
    ])->handle();

    assertDatabaseMissing('genders', [
        'id' => $gender->id,
    ]);
});

it('fails to delete a category model when it is referenced', function (): void {
    Schema::create('temporary_category_references', function (Blueprint $table): void {
        $table->id();
        $table->foreignId('category_id')->constrained('categories');
    });

    try {
        $category = Category::factory()->create();

        DB::table('temporary_category_references')->insert([
            'category_id' => $category->id,
        ]);

        expect(fn () => resolve(DeleteCategoryAction::class, [
            'category' => $category,
        ])->handle())->toThrow(ModelInUseException::class);
    } finally {
        Schema::dropIfExists('temporary_category_references');
    }
});

dataset('missing required category fields', [
    'missing English name' => [['name_en' => null]],
    'very short English name' => [['name_en' => str_repeat('a', 1)]],
    'very long English name' => [['name_en' => str_repeat('a', 101)]],
    'missing Arabic name' => [['name_ar' => null]],
    'very short Arabic name' => [['name_ar' => str_repeat('a', 1)]],
    'very long Arabic name' => [['name_ar' => str_repeat('a', 101)]],
]);

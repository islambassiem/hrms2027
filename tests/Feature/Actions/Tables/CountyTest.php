<?php

use App\Actions\Tables\Country\CreateCountryAction;
use App\Actions\Tables\Country\DeleteCountryAction;
use App\Actions\Tables\Country\UpdateCountryAction;
use App\Data\CountryData;
use App\Exceptions\ModelInUseException;
use App\Models\Country;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseMissing;

it('creates a country model', function (): void {
    $payload = Country::factory()->make();

    $created = resolve(CreateCountryAction::class, [
        'data' => CountryData::from($payload),
    ])->handle();

    expect($created)
        ->toBeInstanceOf(Country::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());

    assertDatabaseCount('countries', 1);
});

it('fails to create a country model when required fields are missing', function (array $overrides): void {
    $country = Country::factory()->make($overrides);

    expect(fn () => resolve(CreateCountryAction::class, [
        'data' => CountryData::from($country),
    ])->handle())->toThrow(ValidationException::class);

})->with('missing required country fields');

it('updates a country model', function (): void {
    $country = Country::factory()->create();
    $payload = Country::factory()->make();

    $updated = resolve(UpdateCountryAction::class, [
        'data' => CountryData::from($payload),
        'country' => $country,
    ])->handle();

    expect($updated)
        ->toBeInstanceOf(Country::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());

    assertDatabaseCount('countries', 1);
});

it('fails to update a country model when required fields are missing', function (array $overrides): void {
    $country = Country::factory()->make($overrides);

    expect(fn () => resolve(UpdateCountryAction::class, [
        'data' => CountryData::from($country),
        'country' => Country::factory()->create(),
    ])->handle())->toThrow(ValidationException::class);

})->with('missing required country fields');

it('deletes a country model', function (): void {
    $country = Country::factory()->create();

    resolve(DeleteCountryAction::class, [
        'country' => $country,
    ])->handle();

    assertDatabaseMissing('countries', [
        'id' => $country->id,
    ]);
});

it('fails to delete a country model when it is referenced', function (): void {
    Schema::create('temporary_country_references', function (Blueprint $table): void {
        $table->id();
        $table->foreignId('country_id')->constrained('countries');
    });

    try {
        $country = Country::factory()->create();

        DB::table('temporary_country_references')->insert([
            'country_id' => $country->id,
        ]);

        expect(fn () => resolve(DeleteCountryAction::class, [
            'country' => $country,
        ])->handle())->toThrow(ModelInUseException::class);
    } finally {
        Schema::dropIfExists('temporary_country_references');
    }
});

dataset('missing required country fields', [
    'missing English name' => [['name_en' => null]],
    'very short English name' => [['name_en' => str_repeat('a', 1)]],
    'very long English name' => [['name_en' => str_repeat('a', 256)]],
    'missing Arabic name' => [['name_ar' => null]],
    'very short Arabic name' => [['name_ar' => str_repeat('a', 1)]],
    'very long Arabic name' => [['name_ar' => str_repeat('a', 256)]],
]);

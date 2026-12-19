<?php

use App\Actions\Tables\Organization\CreateOrganizationAction;
use App\Actions\Tables\Organization\DeleteOrganizationAction;
use App\Actions\Tables\Organization\UpdateOrganizationAction;
use App\Data\OrganizationData;
use App\Exceptions\ModelInUseException;
use App\Models\Organization;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseMissing;

it('creates an organization model', function (): void {
    $payload = Organization::factory()->make();

    $created = resolve(CreateOrganizationAction::class, [
        'data' => OrganizationData::from($payload),
    ])->handle();

    expect($created)
        ->toBeInstanceOf(Organization::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());

    assertDatabaseCount('organizations', 1);
});

it('fails to create an organization model when required fields are missing', function (array $overrides): void {
    $organization = Organization::factory()->make($overrides);

    expect(fn () => resolve(CreateOrganizationAction::class, [
        'data' => OrganizationData::from($organization),
    ])->handle())->toThrow(ValidationException::class);

})->with('missing required organization fields');

it('updates an organization model', function (): void {
    $organization = Organization::factory()->create();
    $payload = Organization::factory()->make();

    $updated = resolve(UpdateOrganizationAction::class, [
        'data' => OrganizationData::from($payload),
        'organization' => $organization,
    ])->handle();

    expect($updated)
        ->toBeInstanceOf(Organization::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());

    assertDatabaseCount('organizations', 1);
});

it('fails to update a organization model when required fields are missing', function (array $overrides): void {
    $organization = Organization::factory()->make($overrides);

    expect(fn () => resolve(UpdateOrganizationAction::class, [
        'data' => OrganizationData::from($organization),
        'organization' => Organization::factory()->create(),
    ])->handle())->toThrow(ValidationException::class);

})->with('missing required organization fields');

it('deletes an organization model', function (): void {
    $organization = Organization::factory()->create();

    resolve(DeleteOrganizationAction::class, [
        'organization' => $organization,
    ])->handle();

    assertDatabaseMissing('genders', [
        'id' => $organization->id,
    ]);
});

it('fails to delete a gender model when it is referenced', function (): void {
    Schema::create('temporary_organization_references', function (Blueprint $table): void {
        $table->id();
        $table->foreignId('organization_id')->constrained('organizations');
    });

    try {
        $organizaiton = Organization::factory()->create();

        DB::table('temporary_organization_references')->insert([
            'organization_id' => $organizaiton->id,
        ]);

        expect(fn () => resolve(DeleteOrganizationAction::class, [
            'organization' => $organizaiton,
        ])->handle())->toThrow(ModelInUseException::class);
    } finally {
        Schema::dropIfExists('temporary_organization_references');
    }
});

dataset('missing required organization fields', [
    'missing English name' => [['name_en' => null]],
    'very short English name' => [['name_en' => str_repeat('a', 1)]],
    'very long English name' => [['name_en' => str_repeat('a', 101)]],
    'missing Arabic name' => [['name_ar' => null]],
    'very short Arabic name' => [['name_ar' => str_repeat('a', 1)]],
    'very long Arabic name' => [['name_ar' => str_repeat('a', 101)]],
    'missing ID number' => [['id_number' => null]],
    'ID number less than 10 digits' => [['id_number' => '123456789']],
    'ID number more than 10 digits' => [['id_number' => '123456789123']],
    'missing CR number' => [['cr_number' => null]],
    'CR number less than 10 digits' => [['cr_number' => '123456789']],
    'CR number more than 10 digits' => [['cr_number' => '123456789123']],
]);

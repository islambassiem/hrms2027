<?php

use App\Actions\Tables\Dependent\CreateDependentAction;
use App\Actions\Tables\Dependent\DeleteDependentAction;
use App\Actions\Tables\Dependent\UpdateDependentAction;
use App\Data\DependentData;
use App\Models\Dependent;
use DomainException;
use Illuminate\Validation\ValidationException;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseMissing;

it('creates a dependent grade model', function (): void {
    $payload = Dependent::factory()->make();

    $created = resolve(CreateDependentAction::class, [
        'data' => DependentData::from($payload),
    ])->handle();

    expect($created)
        ->toBeInstanceOf(Dependent::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());

    assertDatabaseCount('dependents', 1);
});

it('fails to create a dependent model with invalid inputs', function (array $overrides): void {
    $payload = Dependent::factory()->make($overrides);

    expect(fn () => resolve(CreateDependentAction::class, [
        'data' => DependentData::from($payload),
    ])->handle())->toThrow(ValidationException::class);
})->with('invalid dependent creation data');

it('updates a dependent model', function (): void {
    $dependent = Dependent::factory()->create();
    $payload = Dependent::factory()->make();

    $updated = resolve(UpdateDependentAction::class, [
        'data' => DependentData::from($payload),
        'dependent' => $dependent,
    ])->handle();

    expect($updated)
        ->toBeInstanceOf(Dependent::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());

    assertDatabaseCount('dependents', 1);
});

it('fails to update a dependent model with invalid inputs', function (array $overrides): void {
    $dependent = Dependent::factory()->create();
    $payload = Dependent::factory()->make($overrides);

    expect(fn () => resolve(UpdateDependentAction::class, [
        'data' => DependentData::from($payload),
        'dependent' => $dependent,
    ])->handle())->toThrow(ValidationException::class);
})->with('invalid dependent data');

it('deletes a dependent model', function (): void {
    $dependent = Dependent::factory()->create([
        'has_insurance' => false,
        'has_ticket' => false,
    ]);

    resolve(DeleteDependentAction::class, [
        'dependent' => $dependent,
    ])->handle();

    assertDatabaseMissing('dependents', [
        'id' => $dependent->id,
    ]);
});

it('fails to delete a dependent when it has ticket', function (): void {
    $dependent = Dependent::factory()->create([
        'has_insurance' => false,
        'has_ticket' => true,
    ]);

    expect(fn () => resolve(DeleteDependentAction::class, [
        'dependent' => $dependent,
    ])->handle())->toThrow(DomainException::class);

});

it('fails to delete a dependent when it has insurance', function (): void {
    $dependent = Dependent::factory()->create([
        'has_insurance' => true,
        'has_ticket' => false,
    ]);

    expect(fn () => resolve(DeleteDependentAction::class, [
        'dependent' => $dependent,
    ])->handle())->toThrow(DomainException::class);

});

dataset('invalid dependent data', invalidDependentData());

dataset('invalid dependent creation data', [
    ...invalidDependentData(),
    ...invalidForeignId('employee_id'),
]);

function invalidDependentData(): array
{
    return [
        ...invalidEnglishString(max: 255),
        ...invalidArabicString(max: 255),
        'identification is less than 10 digits' => [['identification' => '123456789']],
        'identification is greater than 10 digits' => [['identification' => '12345678910']],
        ...invalidForeignId('gender_id'),
    ];
}

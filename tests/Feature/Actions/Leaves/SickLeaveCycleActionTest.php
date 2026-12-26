<?php

use App\Actions\Leave\CreateSickLeaveCycleAction;
use App\Data\SickLeaveCycleData;
use App\Models\Employee;
use App\Models\SickLeaveCycle;
use Carbon\CarbonImmutable;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Validation\ValidationException;

it('creates a new sick leave cycle', function (): void {
    $payload = SickLeaveCycle::factory()->make();

    $created = resolve(CreateSickLeaveCycleAction::class, [
        'data' => SickLeaveCycleData::from($payload),
    ])->handle();

    expect($created)
        ->toBeInstanceOf(SickLeaveCycle::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());
});

it('fails to create a cycle with invalid data', function (array $overrides): void {
    $payload = SickLeaveCycle::factory()->make($overrides);

    expect(fn () => resolve(CreateSickLeaveCycleAction::class, [
        'data' => SickLeaveCycleData::from($payload),
    ])->handle())->toThrow(ValidationException::class);
})->with([
    ...invalidForeignId('employee_id'),
]);

it('fails to create more than more than once cycle for the same employee at the same date', function (): void {
    $employee = Employee::factory()->create();
    $payload = [
        'employee_id' => $employee->id,
        'starts_on' => CarbonImmutable::parse('2026-12-26'),
    ];
    SickLeaveCycle::factory()->create($payload);

    expect(fn () => resolve(CreateSickLeaveCycleAction::class, [
        'data' => SickLeaveCycleData::from($payload),
    ])->handle())->toThrow(UniqueConstraintViolationException::class);
});

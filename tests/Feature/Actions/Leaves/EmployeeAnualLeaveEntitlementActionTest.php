<?php

use App\Actions\Leave\EmployeeAnualLeaveEntitlementAction;
use App\Data\EmployeeAnualLeaveEntitlementData;
use App\Models\Employee;
use App\Models\EmployeeAnnualLeaveEntitlement;
use Illuminate\Validation\ValidationException;

it('entitles number of days to an employee', function (): void {
    $employee = Employee::factory()->create();
    $payload = EmployeeAnnualLeaveEntitlement::factory()->make([
        'employee_id' => $employee->id,
        'effective_to' => null,
    ]);

    $assignment = resolve(EmployeeAnualLeaveEntitlementAction::class, [
        'data' => EmployeeAnualLeaveEntitlementData::from($payload),
    ])->handle();

    expect($assignment)
        ->toBeInstanceOf(EmployeeAnnualLeaveEntitlement::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());

    expect($employee->annualLeaveEntitlement()->first())
        ->not->toBeNull()
        ->days_per_year->toBe($payload->days_per_year);
});

it('fails to assign employee annual balance', function (array $overrides): void {
    Employee::factory()->create();

    expect(fn () => resolve(EmployeeAnualLeaveEntitlementAction::class, [
        'data' => EmployeeAnualLeaveEntitlementData::from($overrides),
    ])->handle())->toThrow(ValidationException::class);
})->with([
    ...invalidForeignId('employee_id'),
    'low days per year' => [
        ['days_per_year' => 20],
    ],
    'high days per year' => [
        ['days_per_year' => 31],
    ],
]);

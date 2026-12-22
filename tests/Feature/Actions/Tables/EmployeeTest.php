<?php

use App\Actions\Tables\Employee\CreateEmployeeAction;
use App\Actions\Tables\Employee\UpdateEmployeeAction;
use App\Data\EmployeeData;
use App\Enums\OrganizationalUnitTypeEnum;
use App\Models\Employee;
use App\Models\OrganizationalUnit;
use Illuminate\Validation\ValidationException;

use function Pest\Laravel\assertDatabaseCount;

it('creates an employee model', function (): void {
    $payload = Employee::factory()->make();

    $created = resolve(CreateEmployeeAction::class, [
        'data' => EmployeeData::from($payload),
    ])->handle();

    expect($created)
        ->toBeInstanceOf(Employee::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());

    assertDatabaseCount('employees', 1);
});

it('fails to create an employee model', function (array $overrides): void {
    $employee = Employee::factory()->make($overrides);

    expect(fn () => resolve(CreateEmployeeAction::class, [
        'data' => EmployeeData::from($employee),
    ])->handle())->toThrow(ValidationException::class);

})->with('invalid employee data');

it('rejects an already existing email', function (): void {
    $existingEmployee = Employee::factory()->create();

    $employee = Employee::factory()->make([
        'email' => $existingEmployee->email,
    ]);

    $data = EmployeeData::from($employee);

    expect(resolve(CreateEmployeeAction::class, ['data' => $data])->handle(...))
        ->toThrow(ValidationException::class);
});

it('updates an employee', function (): void {
    $employee = Employee::factory()->create();
    $payload = Employee::factory()->make();
    $data = EmployeeData::from($payload);

    $updated = resolve(UpdateEmployeeAction::class, [
        'data' => $data,
        'employee' => $employee,
    ])->handle();

    expect($updated)
        ->toBeInstanceOf(Employee::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());
});

it('fails to update employee with invalid inputs', function (array $overrides): void {
    $payload = Employee::factory()->make($overrides);

    expect(fn () => resolve(UpdateEmployeeAction::class, [
        'data' => EmployeeData::from($payload),
        'employee' => Employee::factory()->create(),
    ])->handle())->toThrow(ValidationException::class);
})->with('invalid employee data');

dataset('invalid employee data', [
    ...invalidEnglishString('first_name_en', 2, 30),
    ...invalidEnglishString('middle_name_en', 2, 30, false),
    ...invalidEnglishString('third_name_en', 2, 30, false),
    ...invalidEnglishString('last_name_en', 2, 30),
    ...invalidArabicString('first_name_ar', 2, 30),
    ...invalidArabicString('middle_name_ar', 2, 30, false),
    ...invalidArabicString('third_name_ar', 2, 30, false),
    ...invalidArabicString('last_name_ar', 2, 30),
    'invalid prefix' => [
        ['employee_code' => '502123'],
    ],

    'too short' => [
        ['employee_code' => '50012'],
    ],

    'too long' => [
        ['employee_code' => '5001234'],
    ],

    'contains letters' => [
        ['employee_code' => '50A123'],
    ],
    'non-existing gender' => [
        ['gender_id' => PHP_INT_MAX],
    ],
    'non-existing marital status' => [
        ['marital_status_id' => PHP_INT_MAX],
    ],
    'non-existing religion' => [
        ['religion_id' => PHP_INT_MAX],
    ],
    'non-existing nationality' => [
        ['nationality_id' => PHP_INT_MAX],
    ],
    'non-existing place of birth' => [
        ['place_of_birth_id' => PHP_INT_MAX],
    ],
    'non-existing special need' => [
        ['special_need_id' => PHP_INT_MAX],
    ],
    'non-existing category' => [
        ['category_id' => PHP_INT_MAX],
    ],
    'non-existing department' => [
        ['department_id' => PHP_INT_MAX],
    ],
    'department belongs to another organizational unit type' => function () {
        $unit = OrganizationalUnit::factory()->create([
            'type' => OrganizationalUnitTypeEnum::COLLEGE->value,
        ]);

        return ['department_id' => $unit->id];
    },
    ...invalidString('home_telephone_number', 9, 20, false),
    ...invalidString('home_country_identity', 9, 20, false),
    'invalid email format' => [
        ['email' => 'not-an-email'],
    ],

    'email too long' => [
        ['email' => str_repeat('a', 250).'@example.com'],
    ],
]);

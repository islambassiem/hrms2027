<?php

use App\Concerns\HasLocalizedName;
use App\Enums\OrganizationalUnitTypeEnum;
use App\Models\Category;
use App\Models\Country;
use App\Models\Employee;
use App\Models\Gender;
use App\Models\MaritalStatus;
use App\Models\OrganizationalUnit;
use App\Models\Religion;
use App\Models\User;
use Illuminate\Database\QueryException;

it('uses HasLocalizedName trait', function (): void {
    expect(Employee::class)
        ->toUseTrait(HasLocalizedName::class);
});

it('has a corresponding user', function (): void {
    $user = User::factory()->create();
    $employee = Employee::factory()
        ->for($user, 'user')
        ->create();

    expect($employee->user)
        ->toBeInstanceOf(User::class)
        ->id->toBe($user->id);
});

it('belongs to a gender', function (): void {
    $gender = Gender::factory()->create();

    $employee = Employee::factory()
        ->for($gender, 'gender')
        ->create();

    expect($employee->gender)
        ->toBeInstanceOf(Gender::class)
        ->id->toBe($gender->id);
});

it('cannot exist without a gender', function (): void {
    expect(fn () => Employee::factory()->create([
        'gender_id' => null,
    ]))->toThrow(QueryException::class);
});

it('belongs to a marital status', function (): void {
    $maritalStatus = MaritalStatus::factory()->create();

    $employee = Employee::factory()
        ->for($maritalStatus, 'maritalStatus')
        ->create();

    expect($employee->gender)
        ->toBeInstanceOf(Gender::class)
        ->id->toBe($maritalStatus->id);
});

it('can exist without a marital status', function (): void {
    $employee = Employee::factory()->create([
        'marital_status_id' => null,
    ]);

    expect($employee->maritalStatus)->toBeNull();
});

it('belongs to a religion', function (): void {
    $religion = Religion::factory()->create();

    $employee = Employee::factory()
        ->for($religion, 'religion')
        ->create();

    expect($employee->religion)
        ->toBeInstanceOf(Religion::class)
        ->id->toBe($religion->id);
});

it('can exist without a religion', function (): void {
    $employee = Employee::factory()->create([
        'religion_id' => null,
    ]);

    expect($employee->religion)->toBeNull();
});

it('belongs to a country', function (): void {
    $country = Country::factory()->create();

    $employee = Employee::factory()
        ->for($country, 'nationality')
        ->create();

    expect($employee->nationality)
        ->toBeInstanceOf(Country::class)
        ->id->toBe($country->id);
});

it('cannot exist without a nationality', function (): void {
    expect(fn () => Employee::factory()->create([
        'nationality_id' => null,
    ]))->toThrow(QueryException::class);
});

it('belongs to a category', function (): void {
    $category = Category::factory()->create();

    $employee = Employee::factory()
        ->for($category, 'category')
        ->create();

    expect($employee->category)
        ->toBeInstanceOf(Category::class)
        ->id->toBe($category->id);
});

it('cannot exist without a category', function (): void {
    expect(fn () => Employee::factory()->create([
        'category_id' => null,
    ]))->toThrow(QueryException::class);
});

it('belongs to a department', function (): void {
    $department = OrganizationalUnit::factory()->state([
        'type' => OrganizationalUnitTypeEnum::DEPARTMENT->value,
    ])->create();

    $employee = Employee::factory()
        ->for($department, 'department')
        ->create();

    expect($employee->department)
        ->toBeInstanceOf(OrganizationalUnit::class)
        ->id->toBe($department->id);
});

it('cannot exist without a department', function (): void {
    expect(fn () => Employee::factory()->create([
        'department_id' => null,
    ]))->toThrow(QueryException::class);
});

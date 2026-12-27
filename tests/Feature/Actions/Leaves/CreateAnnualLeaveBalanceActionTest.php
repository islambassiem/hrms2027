<?php

use App\Actions\Leave\CreateAnnualLeaveBalaceAction;
use App\Actions\Leave\UpdateAnnualLeaveBalanceAction;
use App\Data\AnnualLeaveBalanceData;
use App\Models\AnnualLeaveBalance;
use App\Models\Employee;

it('creates an annual leave balance record', function (): void {
    $payload = AnnualLeaveBalance::factory()->make();

    $created = resolve(CreateAnnualLeaveBalaceAction::class, [
        'data' => AnnualLeaveBalanceData::from($payload),
    ])->handle();

    expect($created)
        ->toBeInstanceOf(AnnualLeaveBalance::class)
        ->exists->toBeTrue();

    expect($created->employee_id)->toBe($payload->employee_id);
    expect($created->balance)->toBe((float) $payload->balance);
});

it('updates an annual leave balane record', function (): void {
    $employee = Employee::factory()->create();
    $payload = AnnualLeaveBalance::factory()->make([
        'employee_id' => $employee->id,
    ]);
    $balance = AnnualLeaveBalance::factory()->create([
        'employee_id' => $employee->id,
    ]);

    $updated = resolve(UpdateAnnualLeaveBalanceAction::class, [
        'data' => AnnualLeaveBalanceData::from($payload),
        'employee' => $employee,
    ])->handle();

    expect($updated)
        ->toBeInstanceOf(AnnualLeaveBalance::class)
        ->exists->toBeTrue();

    expect($updated->balance)
        ->not->toBe((float) $balance->balance)
        ->toBe((float) $payload->balance);
});

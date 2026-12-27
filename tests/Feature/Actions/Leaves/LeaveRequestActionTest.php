<?php

use App\Actions\Leave\CreateLeaveRequestAction;
use App\Actions\Leave\UpdateLeaveRequestAction;
use App\Data\LeaveRequestData;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use Carbon\CarbonImmutable;
use Illuminate\Validation\ValidationException;

it('creates a lave request model', function (): void {
    $payload = LeaveRequest::factory()->make();

    $created = resolve(CreateLeaveRequestAction::class, [
        'data' => LeaveRequestData::from($payload),
    ])->handle();

    $payload['total_days'] = $payload->end_date->diff($payload->start_date)->days + 1;

    expect($created)
        ->toBeInstanceOf(LeaveRequest::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());
});

it('fails to create a leave request model with invalid inputs', function (array $overrides): void {
    $payload = LeaveRequest::factory()->make($overrides);

    expect(fn () => resolve(CreateLeaveRequestAction::class, [
        'data' => LeaveRequestData::from($payload),
    ])->handle())->toThrow(ValidationException::class);
})->with('invalid creation inputs');

it('fails to create a leave request for overlapping dates', function (): void {
    $employee = Employee::factory()->create();
    $leaveType = LeaveType::factory()->create();
    LeaveRequest::factory()->create([
        'employee_id' => $employee->id,
        'leave_type_id' => $leaveType->id,
        'start_date' => CarbonImmutable::parse('2026-12-01'),
        'end_date' => CarbonImmutable::parse('2026-12-31'),
    ]);
    $payload = LeaveRequest::factory()->make([
        'employee_id' => $employee->id,
        'leave_type_id' => $leaveType->id,
        'start_date' => '2026-12-10',
        'end_date' => '2026-12-15',
    ]);

    expect(fn () => resolve(CreateLeaveRequestAction::class, [
        'data' => LeaveRequestData::from($payload),
    ])->handle())->toThrow(ValidationException::class);
});

it('creates a leave request with no overlap', function ($startDate, $endDate): void {
    $employee = Employee::factory()->create();
    $leaveType = LeaveType::factory()->create();
    LeaveRequest::factory()->create([
        'employee_id' => $employee->id,
        'leave_type_id' => $leaveType->id,
        'start_date' => CarbonImmutable::parse('2026-11-01'),
        'end_date' => CarbonImmutable::parse('2026-11-30'),
    ]);
    $payload = LeaveRequest::factory()->make([
        'employee_id' => $employee->id,
        'leave_type_id' => $leaveType->id,
        'start_date' => $startDate,
        'end_date' => $endDate,
    ]);

    $created = resolve(CreateLeaveRequestAction::class, [
        'data' => LeaveRequestData::from($payload),
    ])->handle();
    $payload['total_days'] = $payload->end_date->diff($payload->start_date)->days + 1;

    expect($created)
        ->toBeInstanceOf(LeaveRequest::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());
})->with([
    ['2026-10-01', '2026-10-31'],
    ['2026-12-01', '2026-12-15'],
    ['2026-12-05', '2026-12-10'],
    ['2026-12-16', '2026-12-31'],
]);

it('fails to create a leave with overlap', function ($startDate, $endDate): void {
    $employee = Employee::factory()->create();
    $leaveType = LeaveType::factory()->create();
    LeaveRequest::factory()->create([
        'employee_id' => $employee->id,
        'leave_type_id' => $leaveType->id,
        'start_date' => CarbonImmutable::parse('2026-11-01'),
        'end_date' => CarbonImmutable::parse('2026-11-30'),
    ]);
    $payload = LeaveRequest::factory()->make([
        'employee_id' => $employee->id,
        'leave_type_id' => $leaveType->id,
        'start_date' => $startDate,
        'end_date' => $endDate,
    ]);

    expect(fn () => resolve(CreateLeaveRequestAction::class, [
        'data' => LeaveRequestData::from($payload),
    ])->handle())->toThrow(ValidationException::class);
})->with([
    ['2026-11-01', '2026-11-01'],
    ['2026-11-30', '2026-11-30'],
    ['2026-11-15', '2026-11-16'],
    ['2026-11-02', '2026-11-02'],
]);

it('updates a leave request model', function (): void {
    $payload = LeaveRequest::factory()->make();
    $request = LeaveRequest::factory()->create();

    $updated = resolve(UpdateLeaveRequestAction::class, [
        'data' => LeaveRequestData::from($payload),
        'request' => $request,
    ])->handle();

    $payload['total_days'] = $payload->end_date->diff($payload->start_date)->days + 1;

    expect($updated)
        ->toBeInstanceOf(LeaveRequest::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());
});

it('fails to update leave request model', function (array $overrides): void {
    $payload = LeaveRequest::factory()->make($overrides);
    $request = LeaveRequest::factory()->create();

    expect(fn () => resolve(UpdateLeaveRequestAction::class, [
        'data' => LeaveRequestData::from($payload),
        'request' => $request,
    ])->handle())->toThrow(ValidationException::class);
})->with('invalid update inputs');

dataset('invalid update inputs', [
    ...invalidInputs(),
]);

dataset('invalid creation inputs', [
    ...invalidForeignId('employee_id'),
    ...invalidInputs(),

]);

function invalidInputs(): array
{
    return [
        ...invalidForeignId('leave_type_id'),
        ...invalidString('reason', max: 255, required: false),
    ];
}

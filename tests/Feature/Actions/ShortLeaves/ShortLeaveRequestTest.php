<?php

use App\Actions\ShortLeave\CreateShortLeaveRequestAction;
use App\Actions\ShortLeave\DeleteShortLeaveRequestAction;
use App\Actions\ShortLeave\UpdateShortLeaveRequestAction;
use App\Data\ShortLeaveRequestData;
use App\Enums\WorkflowStatusEnum;
use App\Models\Employee;
use App\Models\ShortLeaveRequest;
use Illuminate\Validation\ValidationException;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseMissing;

it('created a short leave request model', function (): void {
    $payload = ShortLeaveRequest::factory()->make();

    $created = resolve(CreateShortLeaveRequestAction::class, [
        'data' => ShortLeaveRequestData::from($payload),
    ])->handle();

    expect($created)
        ->toBeInstanceOf(ShortLeaveRequest::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());

    assertDatabaseCount('short_leave_requests', 1);
});

it('fails to update short leave model with invalid data', function (array $overrides): void {
    $payload = ShortLeaveRequest::factory()->make($overrides);

    expect(fn () => resolve(CreateShortLeaveRequestAction::class, [
        'data' => ShortLeaveRequestData::from($payload),
    ])->handle())->toThrow(ValidationException::class);
})->with('invalid inputs');

it('updates a short leave request', function (): void {
    $employee = Employee::factory()->create();
    $shortLeave = ShortLeaveRequest::factory()->create([
        'employee_id' => $employee->id,
    ]);
    $payload = ShortLeaveRequest::factory()->make([
        'employee_id' => $employee->id,
        'status' => WorkflowStatusEnum::APPROVED,
    ]);

    $updated = resolve(UpdateShortLeaveRequestAction::class, [
        'data' => ShortLeaveRequestData::from($payload),
        'shortLeave' => $shortLeave,
    ])->handle();

    expect($updated)
        ->toBeInstanceOf(ShortLeaveRequest::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());

    assertDatabaseCount('short_leave_requests', 1);
});

it('deletes a short leave request', function (): void {
    $shortLeave = ShortLeaveRequest::factory()->create();

    resolve(DeleteShortLeaveRequestAction::class, [
        'shortLeave' => $shortLeave,
    ])->handle();

    assertDatabaseMissing('short_leave_requests', [
        'id' => $shortLeave->id,
    ]);
});

dataset('invalid inputs', [
    ...invalidForeignId('employee_id'),
]);

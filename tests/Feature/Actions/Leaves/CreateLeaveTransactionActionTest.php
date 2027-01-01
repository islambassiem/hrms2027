<?php

use App\Actions\Leave\CreateLeaveTransactionAction;
use App\Data\LeaveTransactionData;
use App\Models\LeaveTransaction;
use Carbon\CarbonImmutable;
use Illuminate\Validation\ValidationException;

use function Pest\Laravel\travelTo;

it('creates a leave transaction model', function (): void {
    $now = CarbonImmutable::parse('2026-12-28 12:00:00');

    travelTo($now);
    $payload = LeaveTransaction::factory()->make();

    $created = resolve(CreateLeaveTransactionAction::class, [
        'data' => LeaveTransactionData::from($payload),
    ])->handle();

    expect($created)
        ->toBeInstanceOf(LeaveTransaction::class)
        ->exists->toBeTrue()
        ->and($created->employee_id)->toBe($payload->employee_id)
        ->and($created->leave_type_id)->toBe($payload->leave_type_id)
        ->and($created->leave_request_id)->toBe($payload->leave_request_id)
        ->and($created->entry_type)->toBe($payload->entry_type)
        ->and($created->days)->toBe((float) $payload->days)
        ->and($created->pay_rate)->toBe($payload->pay_rate)
        ->and($created->transaction_date->is($now))->toBeTrue()
        ->and($created->dedupe_key)->toBe("{$payload->entry_type->value}:{$payload->employee_id}:{$now->format('Y-m')}")
        ->and($created->notes)->toBe($payload->notes);
});

it('fails to create transaction record', function (array $overrides): void {
    $payload = LeaveTransaction::factory()->make($overrides);

    expect(fn () => resolve(CreateLeaveTransactionAction::class, [
        'data' => LeaveTransactionData::from($payload),
    ])->handle())->toThrow(ValidationException::class);
})->with('invalid transaction');

dataset('invalid transaction', [
    ...invalidForeignId('employee_id'),
    ...invalidForeignId('leave_type_id'),
    ...invalidForeignId('leave_request_id'),
    'pay rate is negative' => [['pay_rate' => -100]],
    'pay rate is more than 100%' => [['pay_rate' => 101]],
    'pay rate is string' => [['pay_rate' => '101']],
    ...invalidString('note', max: 255, required: false),
]);

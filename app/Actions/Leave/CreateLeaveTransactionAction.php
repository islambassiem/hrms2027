<?php

namespace App\Actions\Leave;

use App\Concerns\Validation\LeaveTransactionValidationRules;
use App\Data\LeaveTransactionData;
use App\Models\LeaveTransaction;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Validator;

class CreateLeaveTransactionAction
{
    use LeaveTransactionValidationRules;

    /**
     * Create a new class instance.
     */
    public function __construct(
        public LeaveTransactionData $data
    ) {
        //
    }

    public function handle(): LeaveTransaction
    {
        /** @var array<string, mixed> $payload */
        $payload = $this->data->toArray();

        $now = CarbonImmutable::now();

        $payload['transaction_date'] = $now;
        $payload['dedupe_key'] = "{$this->data->entry_type->value}:{$this->data->employee_id}:{$now->format('Y-m')}";

        Validator::make(
            $payload,
            $this->createRules(),
        )->validate();

        return LeaveTransaction::query()->create($payload);
    }
}

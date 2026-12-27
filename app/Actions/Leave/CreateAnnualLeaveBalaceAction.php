<?php

namespace App\Actions\Leave;

use App\Concerns\Validation\AnnualLeaveBalanceValidationRules;
use App\Data\AnnualLeaveBalanceData;
use App\Models\AnnualLeaveBalance;
use Illuminate\Support\Facades\Validator;

class CreateAnnualLeaveBalaceAction
{
    use AnnualLeaveBalanceValidationRules;

    /**
     * Create a new class instance.
     */
    public function __construct(
        public AnnualLeaveBalanceData $data
    ) {
        //
    }

    public function handle(): AnnualLeaveBalance
    {
        Validator::make(
            $this->data->toArray(),
            $this->createRules(),
        )->validate();

        /** @var array<string, mixed> $payload */
        $payload = $this->data->toArray();

        return AnnualLeaveBalance::query()->create($payload);
    }
}

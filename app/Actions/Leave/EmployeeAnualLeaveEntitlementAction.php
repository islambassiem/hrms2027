<?php

namespace App\Actions\Leave;

use App\Concerns\Validation\EmployeeAnnualLeaveEntitlementValidationRules;
use App\Data\EmployeeAnualLeaveEntitlementData;
use App\Models\EmployeeAnnualLeaveEntitlement;
use Illuminate\Support\Facades\Validator;

class EmployeeAnualLeaveEntitlementAction
{
    use EmployeeAnnualLeaveEntitlementValidationRules;

    public function __construct(
        public EmployeeAnualLeaveEntitlementData $data
    ) {}

    public function handle(): EmployeeAnnualLeaveEntitlement
    {
        Validator::make(
            $this->data->toArray(),
            $this->createRules(),
        )->validate();

        /** @var array<string, mixed> $payload */
        $payload = $this->data->toArray();

        return EmployeeAnnualLeaveEntitlement::query()->create($payload);
    }
}

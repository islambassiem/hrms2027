<?php

namespace App\Actions\Tables\Organization;

use App\Concerns\Validation\OrganizationValidationRules;
use App\Data\OrganizationData;
use App\Models\Organization;
use Illuminate\Support\Facades\Validator;

class CreateOrganizationAction
{
    use OrganizationValidationRules;

    /**
     * Create a new class instance.
     */
    public function __construct(
        public OrganizationData $data
    ) {
        //
    }

    public function handle(): Organization
    {
        Validator::make(
            $this->data->toArray(),
            $this->createRules(),
        )->validate();

        /** @var array<string, mixed> $payload */
        $payload = $this->data->toArray();

        return Organization::query()->create($payload);
    }
}

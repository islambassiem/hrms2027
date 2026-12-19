<?php

namespace App\Actions\Tables\Organization;

use App\Concerns\Validation\OrganizationValidationRules;
use App\Data\OrganizationData;
use App\Models\Organization;
use Illuminate\Support\Facades\Validator;

class UpdateOrganizationAction
{
    use OrganizationValidationRules;

    /**
     * Create a new class instance.
     */
    public function __construct(
        public OrganizationData $data,
        public Organization $organization
    ) {
        //
    }

    public function handle(): Organization
    {
        Validator::make(
            $this->data->toArray(),
            $this->updateRules(),
        )->validate();

        /** @var array<string, mixed> $payload */
        $payload = $this->data->toArray();

        $this->organization->update($payload);

        return $this->organization;
    }
}

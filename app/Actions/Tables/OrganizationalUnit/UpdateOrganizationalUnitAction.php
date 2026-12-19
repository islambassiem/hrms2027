<?php

namespace App\Actions\Tables\OrganizationalUnit;

use App\Concerns\Validation\OrganizationalUnitValidationRules;
use App\Data\OrganizationalUnitData;
use App\Models\OrganizationalUnit;
use Illuminate\Support\Facades\Validator;

class UpdateOrganizationalUnitAction
{
    use OrganizationalUnitValidationRules;

    /**
     * Create a new class instance.
     */
    public function __construct(
        public OrganizationalUnitData $data,
        public OrganizationalUnit $unit
    ) {
        //
    }

    public function handle(): OrganizationalUnit
    {
        Validator::make(
            $this->data->toArray(),
            $this->createRules(),
        )->validate();

        /** @var array<string, mixed> $payload */
        $payload = $this->data->toArray();

        $this->unit->update($payload);

        return $this->unit;
    }
}

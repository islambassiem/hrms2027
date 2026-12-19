<?php

namespace App\Actions\Tables\OrganizationalUnit;

use App\Actions\DeleteModelAction;
use App\Models\OrganizationalUnit;

class DeleteOrganizationalUnitAction
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public OrganizationalUnit $unit
    ) {
        //
    }

    public function handle(): void
    {
        resolve(DeleteModelAction::class, [
            'model' => $this->unit,
        ])->handle();
    }
}

<?php

namespace App\Actions\Tables\Organization;

use App\Actions\DeleteModelAction;
use App\Models\Organization;

class DeleteOrganizationAction
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public Organization $organization
    ) {
        //
    }

    public function handle(): void
    {
        resolve(DeleteModelAction::class, [
            'model' => $this->organization,
        ])->handle();
    }
}

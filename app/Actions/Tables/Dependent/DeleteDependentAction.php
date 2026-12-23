<?php

namespace App\Actions\Tables\Dependent;

use App\Actions\DeleteModelAction;
use App\Models\Dependent;
use DomainException;

class DeleteDependentAction
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public Dependent $dependent
    ) {
        //
    }

    public function handle(): void
    {
        throw_if($this->dependent->has_insurance || $this->dependent->has_ticket, DomainException::class, 'Dependent cannot be deleted');
        resolve(DeleteModelAction::class, [
            'model' => $this->dependent,
        ])->handle();
    }
}

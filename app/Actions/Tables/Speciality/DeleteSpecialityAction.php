<?php

namespace App\Actions\Tables\Speciality;

use App\Actions\DeleteModelAction;
use App\Models\Speciality;

class DeleteSpecialityAction
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public Speciality $speciality
    ) {
        //
    }

    public function handle(): void
    {
        resolve(DeleteModelAction::class, [
            'model' => $this->speciality,
        ])->handle();
    }
}

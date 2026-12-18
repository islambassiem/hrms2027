<?php

namespace App\Actions\Tables\Gender;

use App\Actions\DeleteModelAction;
use App\Models\Gender;

class DeleteGenderAction
{
    public function __construct(
        public readonly Gender $gender,
    ) {}

    public function handle(): void
    {
        resolve(DeleteModelAction::class, [
            'model' => $this->gender,
        ])->handle();
    }
}

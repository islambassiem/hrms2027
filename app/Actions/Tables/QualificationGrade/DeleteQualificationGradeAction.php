<?php

namespace App\Actions\Tables\QualificationGrade;

use App\Actions\DeleteModelAction;
use App\Models\QualificationGrade;

class DeleteQualificationGradeAction
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public QualificationGrade $grade
    ) {
        //
    }

    public function handle(): void
    {
        resolve(DeleteModelAction::class, [
            'model' => $this->grade,
        ])->handle();
    }
}

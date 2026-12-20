<?php

namespace App\Actions\Tables\QualificationGrade;

use App\Concerns\Validation\QualificationGradeValidationRules;
use App\Data\QualificationGradeData;
use App\Models\QualificationGrade;
use Illuminate\Support\Facades\Validator;

class UpdateQualificationGradeAction
{
    use QualificationGradeValidationRules;

    /**
     * Create a new class instance.
     */
    public function __construct(
        public QualificationGradeData $data,
        public QualificationGrade $grade
    ) {
        //
    }

    public function handle(): QualificationGrade
    {
        Validator::make(
            $this->data->toArray(),
            $this->updateRules(),
        )->validate();

        /** @var array<string, mixed> */
        $payload = $this->data->toArray();

        $this->grade->update($payload);

        return $this->grade;
    }
}

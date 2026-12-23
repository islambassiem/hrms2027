<?php

namespace App\Concerns\Validation;

use App\Enums\FamilyRelationshipEnum;
use App\Rules\ArabicLettersOnly;
use App\Rules\EnglishLettersOnly;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

trait DependentValidationRules
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function createRules()
    {
        return [
            'employee_id' => ['required', 'integer', 'exists:employees,id'],
            ...$this->baseRules(),
        ];
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function updateRules()
    {
        return [
            ...$this->baseRules(),
        ];
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    private function baseRules()
    {
        return [
            'name_en' => ['required', 'string', 'min:2', 'max:255', new EnglishLettersOnly],
            'name_ar' => ['required', 'string', 'min:2', 'max:255', new ArabicLettersOnly],
            'identification' => ['required', 'numeric', 'digits:10'],
            'gender_id' => ['required', 'integer', 'exists:genders,id'],
            'date_of_birth' => ['required', 'date'],
            'relationship' => ['required', Rule::enum(FamilyRelationshipEnum::class)],
            'has_insurance' => ['sometimes', 'boolean'],
            'has_ticket' => ['sometimes', 'boolean'],
        ];
    }
}

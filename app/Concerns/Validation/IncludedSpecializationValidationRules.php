<?php

namespace App\Concerns\Validation;

use App\Rules\ArabicLettersOnly;
use App\Rules\EnglishLettersOnly;
use Illuminate\Contracts\Validation\ValidationRule;

trait IncludedSpecializationValidationRules
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function createRules()
    {
        return [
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
            'name_en' => ['required', 'string', 'min:2', 'max:100', new EnglishLettersOnly],
            'name_ar' => ['required', 'string', 'min:2', 'max:100', new ArabicLettersOnly],
            'code' => ['nullable', 'string', 'min:1', 'max:10'],
            'sort_order' => ['nullable', 'numeric', 'digits_between:1,2'],
        ];
    }
}

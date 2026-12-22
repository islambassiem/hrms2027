<?php

namespace App\Concerns\Validation;

use App\Rules\ArabicLettersOnly;
use App\Rules\EnglishLettersOnly;
use Illuminate\Contracts\Validation\ValidationRule;

trait CountryValidationRules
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
            'name_en' => ['required', 'string', 'min:2', 'max:255', new EnglishLettersOnly],
            'name_ar' => ['required', 'string', 'min:2', 'max:255', new ArabicLettersOnly],
            'code' => ['nullable', 'min:2', 'max:10'],
            'sort_order' => ['nullable', 'numeric', 'digits_between:1,5'],
            'lang' => ['nullable', 'string', 'min:2', 'max:2'],
        ];
    }
}

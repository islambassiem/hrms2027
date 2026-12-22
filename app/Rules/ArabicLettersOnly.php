<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

class ArabicLettersOnly implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! \is_string($value)) {
            return;
        }

        if (! preg_match('/^[\x{0621}-\x{064A}\s]+$/u', $value)) {
            $fail('The :attribute field must contain only Arabic letters.');
        }
    }
}

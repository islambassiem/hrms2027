<?php

namespace App\Http\Requests;

use App\Concerns\Validation\ShortLeaveRequestValidationRules;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateShortLeaveRequestRequest extends FormRequest
{
    use ShortLeaveRequestValidationRules;

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return $this->updateRules();
    }
}

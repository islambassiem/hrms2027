<?php

namespace App\Http\Requests;

use App\Concerns\Validation\SpecialNeedValidationRules;
use App\Enums\PermissionsEnum;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSpecialNeedRequest extends FormRequest
{
    use SpecialNeedValidationRules;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return request()->user()?->can(PermissionsEnum::SPECIAL_NEED_UPDATE->value) ?? false;
    }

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

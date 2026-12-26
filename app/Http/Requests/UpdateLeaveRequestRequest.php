<?php

namespace App\Http\Requests;

use App\Concerns\Validation\LeaveRequestValidationRules;
use App\Data\LeaveRequestData;
use App\Enums\PermissionsEnum;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateLeaveRequestRequest extends FormRequest
{
    use LeaveRequestValidationRules;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return request()->user()?->can(PermissionsEnum::LEAVE_REQUEST_UPDATE->value) ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $data = LeaveRequestData::from($this->all());

        return $this->updateRules($data);
    }
}

<?php

namespace App\Http\Requests;

use App\Concerns\Validation\LeaveRequestValidationRules;
use App\Data\LeaveRequestData;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreLeaveRequestRequest extends FormRequest
{
    use LeaveRequestValidationRules;

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $data = LeaveRequestData::from($this->all());

        return $this->createRules($data);
    }
}

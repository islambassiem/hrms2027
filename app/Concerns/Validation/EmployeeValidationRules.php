<?php

namespace App\Concerns\Validation;

use App\Enums\OrganizationalUnitTypeEnum;
use App\Models\Employee;
use App\Rules\ArabicLettersOnly;
use App\Rules\EnglishLettersOnly;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

trait EmployeeValidationRules
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function createRules()
    {
        return [
            ...$this->baseRules(),
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'email' => [...$this->emailRules(), Rule::unique('employees', 'email')],
            'employee_code' => ['required', 'string', 'regex:/^50[0-9][0-9]{3}$/', Rule::unique('employees', 'employee_code')],
        ];
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function updateRules(Employee $employee)
    {
        return [
            ...$this->baseRules(),
            'email' => [...$this->emailRules(), Rule::unique('employees', 'email')->ignore($employee->id)],
            'employee_code' => ['required', 'string', 'regex:/^50[0-9][0-9]{3}$/', Rule::unique('employees', 'employee_code')->ignore($employee->id)],
        ];
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    private function baseRules()
    {
        return [
            'head_id' => ['nullable', 'integer', 'exists:employees,id'],

            'first_name_en' => ['required', 'string', 'min:2', 'max:30', new EnglishLettersOnly],
            'middle_name_en' => ['nullable', 'string', 'min:2', 'max:30', new EnglishLettersOnly],
            'third_name_en' => ['nullable', 'string', 'min:2', 'max:30', new EnglishLettersOnly],
            'last_name_en' => ['required', 'string', 'min:2', 'max:30', new EnglishLettersOnly],

            'first_name_ar' => ['required', 'string', 'min:2', 'max:30', new ArabicLettersOnly],
            'middle_name_ar' => ['nullable', 'string', 'min:2', 'max:30', new ArabicLettersOnly],
            'third_name_ar' => ['nullable', 'string', 'min:2', 'max:30', new ArabicLettersOnly],
            'last_name_ar' => ['required', 'string', 'min:2', 'max:30', new ArabicLettersOnly],

            'gender_id' => ['required', 'integer', 'exists:genders,id'],
            'marital_status_id' => ['nullable', 'integer', 'exists:marital_statuses,id'],
            'religion_id' => ['nullable', 'integer', 'exists:religions,id'],
            'nationality_id' => ['required', 'integer', 'exists:countries,id'],
            'place_of_birth_id' => ['nullable', 'integer', 'exists:countries,id'],
            'special_need_id' => ['nullable', 'integer', 'exists:special_needs,id'],

            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'department_id' => [
                'required',
                'integer',
                Rule::exists('organizational_units', 'id')
                    ->where('type', OrganizationalUnitTypeEnum::DEPARTMENT->value),
            ],

            'phone' => ['required', 'string', 'regex:/^[0-9]{10}$/'],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],

            'date_of_birth' => ['required', 'date', 'before:today'],
            'joining_date' => ['required', 'date'],
            'resignation_date' => ['nullable', 'date', 'after:joining_date'],

            'home_telephone_number' => ['nullable', 'string', 'min:9', 'max:20'],
            'home_country_identity' => ['nullable', 'string', 'min:9', 'max:20'],
        ];
    }

    /**
     * @return string[]
     */
    private function emailRules(): array
    {
        return ['required', 'string', 'email', 'max:255'];
    }
}

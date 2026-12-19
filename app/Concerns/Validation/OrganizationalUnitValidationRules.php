<?php

namespace App\Concerns\Validation;

use App\Enums\OrganizationalUnitTypeEnum;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

trait OrganizationalUnitValidationRules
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
            'name_en' => ['required', 'string', 'min:2', 'max:150'],
            'name_ar' => ['required', 'string', 'min:2', 'max:150'],
            'type' => ['required', Rule::enum(OrganizationalUnitTypeEnum::class)],
            'parent_id' => ['nullable', Rule::exists('organizational_units', 'id')],
            'head_id' => ['nullable', 'integer'],  // TODO make head_id required and exists in employees table after creating the employees table
            'code' => ['nullable', 'string', 'min:1', 'max:10'],
            'sort_order' => ['nullable', 'numeric', 'digits_between:1,3'],
        ];
    }
}

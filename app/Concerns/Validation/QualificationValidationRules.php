<?php

namespace App\Concerns\Validation;

use Illuminate\Contracts\Validation\ValidationRule;

trait QualificationValidationRules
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
            'major_id' => ['required', 'integer', 'exists:specialities,id'],
            'minor_id' => ['nullable', 'integer', 'exists:specialities,id'],
            'educational_sublevel_id' => ['nullable', 'integer', 'exists:educational_sublevels,id'],
            'included_specialty_id' => ['nullable', 'integer', 'exists:included_specializations,id'],
            'institution_name' => ['required', 'string', 'min:2', 'max:255'],
            'college_name' => ['nullable', 'string', 'min:2', 'max:255'],
            'scientific_degree_id' => ['nullable', 'integer', 'exists:scientific_degrees,id'],
            'graduation_date' => ['required', 'date', 'before_or_equal:today'],
            'graduation_country_id' => ['required', 'integer', 'exists:countries,id'],
            'is_last_qualification' => ['required', 'boolean'],
            'rating_id' => ['nullable', 'integer', 'exists:qualification_grades,id'],
            'gpa' => ['nullable', 'numeric', 'min:0', 'max:5', 'decimal:0,5'],
            'gpa_type_id' => ['nullable', 'integer', 'exists:gpa_types,id'],
            'is_authenticated' => ['required', 'boolean'],
            'study_type_id' => ['nullable', 'integer', 'exists:study_types,id'],
            'city' => ['nullable', 'min:2', 'max:255'],
        ];
    }
}

<?php

namespace App\Http\Requests;

use App\Concerns\Validation\StudyTypeValidationRules;
use App\Enums\PermissionsEnum;
use App\Enums\WorkflowStatusEnum;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudyTypeRequest extends FormRequest
{
    use StudyTypeValidationRules;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return request()->user()?->can(PermissionsEnum::STUDY_TYPES_UPDATE->value) ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'workflow_step_id' => ['required', 'integer', 'exists:workflow_steps,id'],
            'actionable_type' => ['required', 'string', 'max:255'],
            'actionable_id' => ['required', 'integer'],
            'actor_id' => ['required', 'integer', 'exists:employees,id'],
            'role_id' => ['required', 'integer', 'exists:roles,id'],
            'action' => ['required', Rule::enum(WorkflowStatusEnum::class)],
            'comment' => ['nullable', 'string', 'max:255'],

        ];

        // return $this->updateRules();
    }
}

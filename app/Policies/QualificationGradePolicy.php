<?php

namespace App\Policies;

use App\Enums\PermissionsEnum;
use App\Models\QualificationGrade;
use App\Models\User;

class QualificationGradePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can(PermissionsEnum::QUALIFICATION_GRADE_VIEW_ALL->value);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, QualificationGrade $qualificationGrade): bool
    {
        return $user->can(PermissionsEnum::QUALIFICATION_GRADE_VIEW->value);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can(PermissionsEnum::QUALIFICATION_GRADE_CREATE->value);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, QualificationGrade $qualificationGrade): bool
    {
        return $user->can(PermissionsEnum::QUALIFICATION_GRADE_UPDATE->value);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, QualificationGrade $qualificationGrade): bool
    {
        return $user->can(PermissionsEnum::QUALIFICATION_GRADE_DELETE->value);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, QualificationGrade $qualificationGrade): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, QualificationGrade $qualificationGrade): bool
    {
        return false;
    }
}

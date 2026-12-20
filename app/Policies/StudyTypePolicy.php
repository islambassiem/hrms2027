<?php

namespace App\Policies;

use App\Enums\PermissionsEnum;
use App\Models\StudyType;
use App\Models\User;

class StudyTypePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can(PermissionsEnum::STUDY_TYPES_VIEW_ALL->value);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, StudyType $studyType): bool
    {
        return $user->can(PermissionsEnum::STUDY_TYPES_VIEW->value);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can(PermissionsEnum::STUDY_TYPES_CREATE->value);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, StudyType $studyType): bool
    {
        return $user->can(PermissionsEnum::STUDY_TYPES_UPDATE->value);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, StudyType $studyType): bool
    {
        return $user->can(PermissionsEnum::STUDY_TYPES_DELETE->value);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, StudyType $studyType): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, StudyType $studyType): bool
    {
        return false;
    }
}

<?php

namespace App\Policies;

use App\Enums\PermissionsEnum;
use App\Models\EducationalSublevel;
use App\Models\User;

class EducationalSublevelPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can(PermissionsEnum::EDUCATIONAL_SUBLEVEL_VIEW_ALL->value);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, EducationalSublevel $educationalSublevel): bool
    {
        return $user->can(PermissionsEnum::EDUCATIONAL_SUBLEVEL_VIEW->value);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can(PermissionsEnum::EDUCATIONAL_SUBLEVEL_CREATE->value);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, EducationalSublevel $educationalSublevel): bool
    {
        return $user->can(PermissionsEnum::EDUCATIONAL_SUBLEVEL_UPDATE->value);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, EducationalSublevel $educationalSublevel): bool
    {
        return $user->can(PermissionsEnum::EDUCATIONAL_SUBLEVEL_DELETE->value);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, EducationalSublevel $educationalSublevel): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, EducationalSublevel $educationalSublevel): bool
    {
        return false;
    }
}

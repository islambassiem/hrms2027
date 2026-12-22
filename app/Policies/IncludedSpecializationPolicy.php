<?php

namespace App\Policies;

use App\Enums\PermissionsEnum;
use App\Models\IncludedSpecialization;
use App\Models\User;

class IncludedSpecializationPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can(PermissionsEnum::INCLUDEDSPECIALIZATION_VIEW_ALL->value);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, IncludedSpecialization $includedSpecialization): bool
    {
        return $user->can(PermissionsEnum::INCLUDEDSPECIALIZATION_VIEW->value);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can(PermissionsEnum::INCLUDEDSPECIALIZATION_CREATE->value);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, IncludedSpecialization $includedSpecialization): bool
    {
        return $user->can(PermissionsEnum::INCLUDEDSPECIALIZATION_UPDATE->value);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, IncludedSpecialization $includedSpecialization): bool
    {
        return $user->can(PermissionsEnum::INCLUDEDSPECIALIZATION_DELETE->value);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, IncludedSpecialization $includedSpecialization): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, IncludedSpecialization $includedSpecialization): bool
    {
        return false;
    }
}

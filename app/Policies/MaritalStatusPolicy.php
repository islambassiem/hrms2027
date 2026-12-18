<?php

namespace App\Policies;

use App\Enums\PermissionsEnum;
use App\Models\MaritalStatus;
use App\Models\User;

class MaritalStatusPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can(PermissionsEnum::MARITAL_STATUS_VIEW_ANY->value);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, MaritalStatus $maritalStatus): bool
    {
        return $user->can(PermissionsEnum::MARITAL_STATUS_VIEW->value);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can(PermissionsEnum::MARITAL_STATUS_CREATE->value);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, MaritalStatus $maritalStatus): bool
    {
        return $user->can(PermissionsEnum::MARITAL_STATUS_UPDATE->value);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, MaritalStatus $maritalStatus): bool
    {
        return $user->can(PermissionsEnum::MARITAL_STATUS_DELETE->value);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, MaritalStatus $maritalStatus): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, MaritalStatus $maritalStatus): bool
    {
        return false;
    }
}

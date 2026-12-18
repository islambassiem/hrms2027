<?php

namespace App\Policies;

use App\Enums\PermissionsEnum;
use App\Models\Religion;
use App\Models\User;

class ReligionPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can(PermissionsEnum::RELIGION_VIEW_ANY->value);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Religion $religion): bool
    {
        return $user->can(PermissionsEnum::RELIGION_VIEW->value);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can(PermissionsEnum::RELIGION_CREATE->value);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Religion $religion): bool
    {
        return $user->can(PermissionsEnum::RELIGION_UPDATE->value);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Religion $religion): bool
    {
        return $user->can(PermissionsEnum::RELIGION_DELETE->value);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Religion $religion): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Religion $religion): bool
    {
        return false;
    }
}

<?php

namespace App\Policies;

use App\Enums\PermissionsEnum;
use App\Models\GpaType;
use App\Models\User;

class GpaTypePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can(PermissionsEnum::GPA_TYPE_VIEW_ALL->value);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, GpaType $gpaType): bool
    {
        return $user->can(PermissionsEnum::GPA_TYPE_VIEW->value);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can(PermissionsEnum::GPA_TYPE_CREATE->value);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, GpaType $gpaType): bool
    {
        return $user->can(PermissionsEnum::GPA_TYPE_UPDATE->value);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, GpaType $gpaType): bool
    {
        return $user->can(PermissionsEnum::GPA_TYPE_DELETE->value);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, GpaType $gpaType): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, GpaType $gpaType): bool
    {
        return false;
    }
}

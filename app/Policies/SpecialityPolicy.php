<?php

namespace App\Policies;

use App\Enums\PermissionsEnum;
use App\Models\Speciality;
use App\Models\User;

class SpecialityPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can(PermissionsEnum::SPECIALITY_VIEW_ALL->value);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Speciality $speciality): bool
    {
        return $user->can(PermissionsEnum::SPECIALITY_VIEW->value);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can(PermissionsEnum::SPECIALITY_CREATE->value);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Speciality $speciality): bool
    {
        return $user->can(PermissionsEnum::SPECIALITY_UPDATE->value);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Speciality $speciality): bool
    {
        return $user->can(PermissionsEnum::SPECIALITY_DELETE->value);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Speciality $speciality): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Speciality $speciality): bool
    {
        return false;
    }
}

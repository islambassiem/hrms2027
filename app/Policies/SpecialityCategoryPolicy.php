<?php

namespace App\Policies;

use App\Enums\PermissionsEnum;
use App\Models\SpecialityCategory;
use App\Models\User;

class SpecialityCategoryPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can(PermissionsEnum::SPECIALITY_CATEGORY_VIEW_ALL->value);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, SpecialityCategory $specialityCategory): bool
    {
        return $user->can(PermissionsEnum::SPECIALITY_CATEGORY_VIEW->value);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can(PermissionsEnum::SPECIALITY_CATEGORY_CREATE->value);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, SpecialityCategory $specialityCategory): bool
    {
        return $user->can(PermissionsEnum::SPECIALITY_CATEGORY_UPDATE->value);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, SpecialityCategory $specialityCategory): bool
    {
        return $user->can(PermissionsEnum::SPECIALITY_CATEGORY_DELETE->value);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, SpecialityCategory $specialityCategory): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, SpecialityCategory $specialityCategory): bool
    {
        return false;
    }
}

<?php

namespace App\Policies;

use App\Enums\PermissionsEnum;
use App\Models\Qualification;
use App\Models\User;

class QualificationPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can(PermissionsEnum::QUALIFICATION_VIEW_ALL->value);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Qualification $qualification): bool
    {
        return $user->can(PermissionsEnum::QUALIFICATION_VIEW->value)
            || $qualification->employee_id === $user->employee?->id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can(PermissionsEnum::QUALIFICATION_CREATE->value);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Qualification $qualification): bool
    {
        return $user->can(PermissionsEnum::QUALIFICATION_UPDATE->value)
            || $qualification->employee_id === $user->employee?->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Qualification $qualification): bool
    {
        return $user->can(PermissionsEnum::QUALIFICATION_DELETE->value)
            || $qualification->employee_id === $user->employee?->id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Qualification $qualification): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Qualification $qualification): bool
    {
        return false;
    }
}

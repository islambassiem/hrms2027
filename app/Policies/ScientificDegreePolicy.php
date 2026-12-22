<?php

namespace App\Policies;

use App\Enums\PermissionsEnum;
use App\Models\ScientificDegree;
use App\Models\User;

class ScientificDegreePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can(PermissionsEnum::SCIENTIFICDEGREE_VIEW_ALL->value);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ScientificDegree $scientificDegree): bool
    {
        return $user->can(PermissionsEnum::SCIENTIFICDEGREE_VIEW->value);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can(PermissionsEnum::SCIENTIFICDEGREE_CREATE->value);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ScientificDegree $scientificDegree): bool
    {
        return $user->can(PermissionsEnum::SCIENTIFICDEGREE_UPDATE->value);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ScientificDegree $scientificDegree): bool
    {
        return $user->can(PermissionsEnum::SCIENTIFICDEGREE_DELETE->value);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, ScientificDegree $scientificDegree): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, ScientificDegree $scientificDegree): bool
    {
        return false;
    }
}

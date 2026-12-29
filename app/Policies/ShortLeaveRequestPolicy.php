<?php

namespace App\Policies;

use App\Enums\PermissionsEnum;
use App\Models\ShortLeaveRequest;
use App\Models\User;

class ShortLeaveRequestPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can(PermissionsEnum::SHORT_LEAVE_REQUEST_VIEW_ALL->value);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ShortLeaveRequest $shortLeaveRequest): bool
    {
        return $user->can(PermissionsEnum::SHORT_LEAVE_REQUEST_VIEW->value)
            || $shortLeaveRequest->employee_id === $user->employee?->id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can(PermissionsEnum::SHORT_LEAVE_REQUEST_CREATE->value);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ShortLeaveRequest $shortLeaveRequest): bool
    {
        return $user->can(PermissionsEnum::SHORT_LEAVE_REQUEST_UPDATE->value)
            || $shortLeaveRequest->employee_id === $user->employee?->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ShortLeaveRequest $shortLeaveRequest): bool
    {
        return $user->can(PermissionsEnum::SHORT_LEAVE_REQUEST_DELETE->value)
            || $shortLeaveRequest->employee_id === $user->employee?->id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, ShortLeaveRequest $shortLeaveRequest): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, ShortLeaveRequest $shortLeaveRequest): bool
    {
        return false;
    }
}

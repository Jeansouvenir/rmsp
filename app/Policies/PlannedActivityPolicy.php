<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\PlannedActivity;
use Illuminate\Auth\Access\HandlesAuthorization;

class PlannedActivityPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:PlannedActivity');
    }

    public function view(AuthUser $authUser, PlannedActivity $plannedActivity): bool
    {
        return $authUser->can('View:PlannedActivity');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:PlannedActivity');
    }

    public function update(AuthUser $authUser, PlannedActivity $plannedActivity): bool
    {
        return $authUser->can('Update:PlannedActivity');
    }

    public function delete(AuthUser $authUser, PlannedActivity $plannedActivity): bool
    {
        return $authUser->can('Delete:PlannedActivity');
    }

    public function restore(AuthUser $authUser, PlannedActivity $plannedActivity): bool
    {
        return $authUser->can('Restore:PlannedActivity');
    }

    public function forceDelete(AuthUser $authUser, PlannedActivity $plannedActivity): bool
    {
        return $authUser->can('ForceDelete:PlannedActivity');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:PlannedActivity');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:PlannedActivity');
    }

    public function replicate(AuthUser $authUser, PlannedActivity $plannedActivity): bool
    {
        return $authUser->can('Replicate:PlannedActivity');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:PlannedActivity');
    }

}
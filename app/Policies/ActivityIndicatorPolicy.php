<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\ActivityIndicator;
use Illuminate\Auth\Access\HandlesAuthorization;

class ActivityIndicatorPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:ActivityIndicator');
    }

    public function view(AuthUser $authUser, ActivityIndicator $activityIndicator): bool
    {
        return $authUser->can('View:ActivityIndicator');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:ActivityIndicator');
    }

    public function update(AuthUser $authUser, ActivityIndicator $activityIndicator): bool
    {
        return $authUser->can('Update:ActivityIndicator');
    }

    public function delete(AuthUser $authUser, ActivityIndicator $activityIndicator): bool
    {
        return $authUser->can('Delete:ActivityIndicator');
    }

    public function restore(AuthUser $authUser, ActivityIndicator $activityIndicator): bool
    {
        return $authUser->can('Restore:ActivityIndicator');
    }

    public function forceDelete(AuthUser $authUser, ActivityIndicator $activityIndicator): bool
    {
        return $authUser->can('ForceDelete:ActivityIndicator');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:ActivityIndicator');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:ActivityIndicator');
    }

    public function replicate(AuthUser $authUser, ActivityIndicator $activityIndicator): bool
    {
        return $authUser->can('Replicate:ActivityIndicator');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:ActivityIndicator');
    }

}
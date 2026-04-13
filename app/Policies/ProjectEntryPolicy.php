<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\ProjectEntry;
use Illuminate\Auth\Access\HandlesAuthorization;

class ProjectEntryPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:ProjectEntry');
    }

    public function view(AuthUser $authUser, ProjectEntry $projectEntry): bool
    {
        return $authUser->can('View:ProjectEntry');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:ProjectEntry');
    }

    public function update(AuthUser $authUser, ProjectEntry $projectEntry): bool
    {
        return $authUser->can('Update:ProjectEntry');
    }

    public function delete(AuthUser $authUser, ProjectEntry $projectEntry): bool
    {
        return $authUser->can('Delete:ProjectEntry');
    }

    public function restore(AuthUser $authUser, ProjectEntry $projectEntry): bool
    {
        return $authUser->can('Restore:ProjectEntry');
    }

    public function forceDelete(AuthUser $authUser, ProjectEntry $projectEntry): bool
    {
        return $authUser->can('ForceDelete:ProjectEntry');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:ProjectEntry');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:ProjectEntry');
    }

    public function replicate(AuthUser $authUser, ProjectEntry $projectEntry): bool
    {
        return $authUser->can('Replicate:ProjectEntry');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:ProjectEntry');
    }

}
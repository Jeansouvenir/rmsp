<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\JournalistProfiles;
use Illuminate\Auth\Access\HandlesAuthorization;

class JournalistProfilesPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:JournalistProfiles');
    }

    public function view(AuthUser $authUser, JournalistProfiles $journalistProfiles): bool
    {
        return $authUser->can('View:JournalistProfiles');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:JournalistProfiles');
    }

    public function update(AuthUser $authUser, JournalistProfiles $journalistProfiles): bool
    {
        return $authUser->can('Update:JournalistProfiles');
    }

    public function delete(AuthUser $authUser, JournalistProfiles $journalistProfiles): bool
    {
        return $authUser->can('Delete:JournalistProfiles');
    }

    public function restore(AuthUser $authUser, JournalistProfiles $journalistProfiles): bool
    {
        return $authUser->can('Restore:JournalistProfiles');
    }

    public function forceDelete(AuthUser $authUser, JournalistProfiles $journalistProfiles): bool
    {
        return $authUser->can('ForceDelete:JournalistProfiles');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:JournalistProfiles');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:JournalistProfiles');
    }

    public function replicate(AuthUser $authUser, JournalistProfiles $journalistProfiles): bool
    {
        return $authUser->can('Replicate:JournalistProfiles');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:JournalistProfiles');
    }

}
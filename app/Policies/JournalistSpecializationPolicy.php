<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\JournalistSpecialization;
use Illuminate\Auth\Access\HandlesAuthorization;

class JournalistSpecializationPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:JournalistSpecialization');
    }

    public function view(AuthUser $authUser, JournalistSpecialization $journalistSpecialization): bool
    {
        return $authUser->can('View:JournalistSpecialization');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:JournalistSpecialization');
    }

    public function update(AuthUser $authUser, JournalistSpecialization $journalistSpecialization): bool
    {
        return $authUser->can('Update:JournalistSpecialization');
    }

    public function delete(AuthUser $authUser, JournalistSpecialization $journalistSpecialization): bool
    {
        return $authUser->can('Delete:JournalistSpecialization');
    }

    public function restore(AuthUser $authUser, JournalistSpecialization $journalistSpecialization): bool
    {
        return $authUser->can('Restore:JournalistSpecialization');
    }

    public function forceDelete(AuthUser $authUser, JournalistSpecialization $journalistSpecialization): bool
    {
        return $authUser->can('ForceDelete:JournalistSpecialization');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:JournalistSpecialization');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:JournalistSpecialization');
    }

    public function replicate(AuthUser $authUser, JournalistSpecialization $journalistSpecialization): bool
    {
        return $authUser->can('Replicate:JournalistSpecialization');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:JournalistSpecialization');
    }

}
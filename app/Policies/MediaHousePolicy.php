<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\MediaHouse;
use Illuminate\Auth\Access\HandlesAuthorization;

class MediaHousePolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:MediaHouse');
    }

    public function view(AuthUser $authUser, MediaHouse $mediaHouse): bool
    {
        return $authUser->can('View:MediaHouse');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:MediaHouse');
    }

    public function update(AuthUser $authUser, MediaHouse $mediaHouse): bool
    {
        return $authUser->can('Update:MediaHouse');
    }

    public function delete(AuthUser $authUser, MediaHouse $mediaHouse): bool
    {
        return $authUser->can('Delete:MediaHouse');
    }

    public function restore(AuthUser $authUser, MediaHouse $mediaHouse): bool
    {
        return $authUser->can('Restore:MediaHouse');
    }

    public function forceDelete(AuthUser $authUser, MediaHouse $mediaHouse): bool
    {
        return $authUser->can('ForceDelete:MediaHouse');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:MediaHouse');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:MediaHouse');
    }

    public function replicate(AuthUser $authUser, MediaHouse $mediaHouse): bool
    {
        return $authUser->can('Replicate:MediaHouse');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:MediaHouse');
    }

}
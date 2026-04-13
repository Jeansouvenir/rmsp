<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\MediaType;
use Illuminate\Auth\Access\HandlesAuthorization;

class MediaTypePolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:MediaType');
    }

    public function view(AuthUser $authUser, MediaType $mediaType): bool
    {
        return $authUser->can('View:MediaType');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:MediaType');
    }

    public function update(AuthUser $authUser, MediaType $mediaType): bool
    {
        return $authUser->can('Update:MediaType');
    }

    public function delete(AuthUser $authUser, MediaType $mediaType): bool
    {
        return $authUser->can('Delete:MediaType');
    }

    public function restore(AuthUser $authUser, MediaType $mediaType): bool
    {
        return $authUser->can('Restore:MediaType');
    }

    public function forceDelete(AuthUser $authUser, MediaType $mediaType): bool
    {
        return $authUser->can('ForceDelete:MediaType');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:MediaType');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:MediaType');
    }

    public function replicate(AuthUser $authUser, MediaType $mediaType): bool
    {
        return $authUser->can('Replicate:MediaType');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:MediaType');
    }

}
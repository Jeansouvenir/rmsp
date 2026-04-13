<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\MediaAssociation;
use Illuminate\Auth\Access\HandlesAuthorization;

class MediaAssociationPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:MediaAssociation');
    }

    public function view(AuthUser $authUser, MediaAssociation $mediaAssociation): bool
    {
        return $authUser->can('View:MediaAssociation');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:MediaAssociation');
    }

    public function update(AuthUser $authUser, MediaAssociation $mediaAssociation): bool
    {
        return $authUser->can('Update:MediaAssociation');
    }

    public function delete(AuthUser $authUser, MediaAssociation $mediaAssociation): bool
    {
        return $authUser->can('Delete:MediaAssociation');
    }

    public function restore(AuthUser $authUser, MediaAssociation $mediaAssociation): bool
    {
        return $authUser->can('Restore:MediaAssociation');
    }

    public function forceDelete(AuthUser $authUser, MediaAssociation $mediaAssociation): bool
    {
        return $authUser->can('ForceDelete:MediaAssociation');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:MediaAssociation');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:MediaAssociation');
    }

    public function replicate(AuthUser $authUser, MediaAssociation $mediaAssociation): bool
    {
        return $authUser->can('Replicate:MediaAssociation');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:MediaAssociation');
    }

}
<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\SspIndicator;
use Illuminate\Auth\Access\HandlesAuthorization;

class SspIndicatorPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:SspIndicator');
    }

    public function view(AuthUser $authUser, SspIndicator $sspIndicator): bool
    {
        return $authUser->can('View:SspIndicator');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:SspIndicator');
    }

    public function update(AuthUser $authUser, SspIndicator $sspIndicator): bool
    {
        return $authUser->can('Update:SspIndicator');
    }

    public function delete(AuthUser $authUser, SspIndicator $sspIndicator): bool
    {
        return $authUser->can('Delete:SspIndicator');
    }

    public function restore(AuthUser $authUser, SspIndicator $sspIndicator): bool
    {
        return $authUser->can('Restore:SspIndicator');
    }

    public function forceDelete(AuthUser $authUser, SspIndicator $sspIndicator): bool
    {
        return $authUser->can('ForceDelete:SspIndicator');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:SspIndicator');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:SspIndicator');
    }

    public function replicate(AuthUser $authUser, SspIndicator $sspIndicator): bool
    {
        return $authUser->can('Replicate:SspIndicator');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:SspIndicator');
    }

}
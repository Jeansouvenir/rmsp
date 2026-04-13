<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\SspOutput;
use Illuminate\Auth\Access\HandlesAuthorization;

class SspOutputPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:SspOutput');
    }

    public function view(AuthUser $authUser, SspOutput $sspOutput): bool
    {
        return $authUser->can('View:SspOutput');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:SspOutput');
    }

    public function update(AuthUser $authUser, SspOutput $sspOutput): bool
    {
        return $authUser->can('Update:SspOutput');
    }

    public function delete(AuthUser $authUser, SspOutput $sspOutput): bool
    {
        return $authUser->can('Delete:SspOutput');
    }

    public function restore(AuthUser $authUser, SspOutput $sspOutput): bool
    {
        return $authUser->can('Restore:SspOutput');
    }

    public function forceDelete(AuthUser $authUser, SspOutput $sspOutput): bool
    {
        return $authUser->can('ForceDelete:SspOutput');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:SspOutput');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:SspOutput');
    }

    public function replicate(AuthUser $authUser, SspOutput $sspOutput): bool
    {
        return $authUser->can('Replicate:SspOutput');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:SspOutput');
    }

}
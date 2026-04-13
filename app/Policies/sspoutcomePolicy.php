<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Sspoutcome;
use Illuminate\Auth\Access\HandlesAuthorization;

class SspoutcomePolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Sspoutcome');
    }

    public function view(AuthUser $authUser, Sspoutcome $sspoutcome): bool
    {
        return $authUser->can('View:Sspoutcome');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Sspoutcome');
    }

    public function update(AuthUser $authUser, Sspoutcome $sspoutcome): bool
    {
        return $authUser->can('Update:Sspoutcome');
    }

    public function delete(AuthUser $authUser, Sspoutcome $sspoutcome): bool
    {
        return $authUser->can('Delete:Sspoutcome');
    }

    public function restore(AuthUser $authUser, Sspoutcome $sspoutcome): bool
    {
        return $authUser->can('Restore:Sspoutcome');
    }

    public function forceDelete(AuthUser $authUser, Sspoutcome $sspoutcome): bool
    {
        return $authUser->can('ForceDelete:Sspoutcome');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Sspoutcome');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Sspoutcome');
    }

    public function replicate(AuthUser $authUser, Sspoutcome $sspoutcome): bool
    {
        return $authUser->can('Replicate:Sspoutcome');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Sspoutcome');
    }

}
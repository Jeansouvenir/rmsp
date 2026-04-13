<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Themes;
use Illuminate\Auth\Access\HandlesAuthorization;

class ThemesPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Themes');
    }

    public function view(AuthUser $authUser, Themes $themes): bool
    {
        return $authUser->can('View:Themes');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Themes');
    }

    public function update(AuthUser $authUser, Themes $themes): bool
    {
        return $authUser->can('Update:Themes');
    }

    public function delete(AuthUser $authUser, Themes $themes): bool
    {
        return $authUser->can('Delete:Themes');
    }

    public function restore(AuthUser $authUser, Themes $themes): bool
    {
        return $authUser->can('Restore:Themes');
    }

    public function forceDelete(AuthUser $authUser, Themes $themes): bool
    {
        return $authUser->can('ForceDelete:Themes');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Themes');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Themes');
    }

    public function replicate(AuthUser $authUser, Themes $themes): bool
    {
        return $authUser->can('Replicate:Themes');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Themes');
    }

}
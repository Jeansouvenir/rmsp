<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\StakeholderThemes;
use Illuminate\Auth\Access\HandlesAuthorization;

class StakeholderThemesPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:StakeholderThemes');
    }

    public function view(AuthUser $authUser, StakeholderThemes $stakeholderThemes): bool
    {
        return $authUser->can('View:StakeholderThemes');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:StakeholderThemes');
    }

    public function update(AuthUser $authUser, StakeholderThemes $stakeholderThemes): bool
    {
        return $authUser->can('Update:StakeholderThemes');
    }

    public function delete(AuthUser $authUser, StakeholderThemes $stakeholderThemes): bool
    {
        return $authUser->can('Delete:StakeholderThemes');
    }

    public function restore(AuthUser $authUser, StakeholderThemes $stakeholderThemes): bool
    {
        return $authUser->can('Restore:StakeholderThemes');
    }

    public function forceDelete(AuthUser $authUser, StakeholderThemes $stakeholderThemes): bool
    {
        return $authUser->can('ForceDelete:StakeholderThemes');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:StakeholderThemes');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:StakeholderThemes');
    }

    public function replicate(AuthUser $authUser, StakeholderThemes $stakeholderThemes): bool
    {
        return $authUser->can('Replicate:StakeholderThemes');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:StakeholderThemes');
    }

}
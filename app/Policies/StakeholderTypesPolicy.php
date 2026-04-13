<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\StakeholderTypes;
use Illuminate\Auth\Access\HandlesAuthorization;

class StakeholderTypesPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:StakeholderTypes');
    }

    public function view(AuthUser $authUser, StakeholderTypes $stakeholderTypes): bool
    {
        return $authUser->can('View:StakeholderTypes');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:StakeholderTypes');
    }

    public function update(AuthUser $authUser, StakeholderTypes $stakeholderTypes): bool
    {
        return $authUser->can('Update:StakeholderTypes');
    }

    public function delete(AuthUser $authUser, StakeholderTypes $stakeholderTypes): bool
    {
        return $authUser->can('Delete:StakeholderTypes');
    }

    public function restore(AuthUser $authUser, StakeholderTypes $stakeholderTypes): bool
    {
        return $authUser->can('Restore:StakeholderTypes');
    }

    public function forceDelete(AuthUser $authUser, StakeholderTypes $stakeholderTypes): bool
    {
        return $authUser->can('ForceDelete:StakeholderTypes');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:StakeholderTypes');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:StakeholderTypes');
    }

    public function replicate(AuthUser $authUser, StakeholderTypes $stakeholderTypes): bool
    {
        return $authUser->can('Replicate:StakeholderTypes');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:StakeholderTypes');
    }

}
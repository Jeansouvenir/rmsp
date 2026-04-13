<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\StakeholderPlans;
use Illuminate\Auth\Access\HandlesAuthorization;

class StakeholderPlansPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:StakeholderPlans');
    }

    public function view(AuthUser $authUser, StakeholderPlans $stakeholderPlans): bool
    {
        return $authUser->can('View:StakeholderPlans');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:StakeholderPlans');
    }

    public function update(AuthUser $authUser, StakeholderPlans $stakeholderPlans): bool
    {
        return $authUser->can('Update:StakeholderPlans');
    }

    public function delete(AuthUser $authUser, StakeholderPlans $stakeholderPlans): bool
    {
        return $authUser->can('Delete:StakeholderPlans');
    }

    public function restore(AuthUser $authUser, StakeholderPlans $stakeholderPlans): bool
    {
        return $authUser->can('Restore:StakeholderPlans');
    }

    public function forceDelete(AuthUser $authUser, StakeholderPlans $stakeholderPlans): bool
    {
        return $authUser->can('ForceDelete:StakeholderPlans');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:StakeholderPlans');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:StakeholderPlans');
    }

    public function replicate(AuthUser $authUser, StakeholderPlans $stakeholderPlans): bool
    {
        return $authUser->can('Replicate:StakeholderPlans');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:StakeholderPlans');
    }

}
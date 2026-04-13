<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\JobOpportunity;
use Illuminate\Auth\Access\HandlesAuthorization;

class JobOpportunityPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:JobOpportunity');
    }

    public function view(AuthUser $authUser, JobOpportunity $jobOpportunity): bool
    {
        return $authUser->can('View:JobOpportunity');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:JobOpportunity');
    }

    public function update(AuthUser $authUser, JobOpportunity $jobOpportunity): bool
    {
        return $authUser->can('Update:JobOpportunity');
    }

    public function delete(AuthUser $authUser, JobOpportunity $jobOpportunity): bool
    {
        return $authUser->can('Delete:JobOpportunity');
    }

    public function restore(AuthUser $authUser, JobOpportunity $jobOpportunity): bool
    {
        return $authUser->can('Restore:JobOpportunity');
    }

    public function forceDelete(AuthUser $authUser, JobOpportunity $jobOpportunity): bool
    {
        return $authUser->can('ForceDelete:JobOpportunity');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:JobOpportunity');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:JobOpportunity');
    }

    public function replicate(AuthUser $authUser, JobOpportunity $jobOpportunity): bool
    {
        return $authUser->can('Replicate:JobOpportunity');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:JobOpportunity');
    }

}
<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\OrganizationProfileCategory;
use Illuminate\Auth\Access\HandlesAuthorization;

class OrganizationProfileCategoryPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:OrganizationProfileCategory');
    }

    public function view(AuthUser $authUser, OrganizationProfileCategory $organizationProfileCategory): bool
    {
        return $authUser->can('View:OrganizationProfileCategory');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:OrganizationProfileCategory');
    }

    public function update(AuthUser $authUser, OrganizationProfileCategory $organizationProfileCategory): bool
    {
        return $authUser->can('Update:OrganizationProfileCategory');
    }

    public function delete(AuthUser $authUser, OrganizationProfileCategory $organizationProfileCategory): bool
    {
        return $authUser->can('Delete:OrganizationProfileCategory');
    }

    public function restore(AuthUser $authUser, OrganizationProfileCategory $organizationProfileCategory): bool
    {
        return $authUser->can('Restore:OrganizationProfileCategory');
    }

    public function forceDelete(AuthUser $authUser, OrganizationProfileCategory $organizationProfileCategory): bool
    {
        return $authUser->can('ForceDelete:OrganizationProfileCategory');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:OrganizationProfileCategory');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:OrganizationProfileCategory');
    }

    public function replicate(AuthUser $authUser, OrganizationProfileCategory $organizationProfileCategory): bool
    {
        return $authUser->can('Replicate:OrganizationProfileCategory');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:OrganizationProfileCategory');
    }

}
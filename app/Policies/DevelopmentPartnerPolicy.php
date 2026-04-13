<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\DevelopmentPartner;
use Illuminate\Auth\Access\HandlesAuthorization;

class DevelopmentPartnerPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:DevelopmentPartner');
    }

    public function view(AuthUser $authUser, DevelopmentPartner $developmentPartner): bool
    {
        return $authUser->can('View:DevelopmentPartner');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:DevelopmentPartner');
    }

    public function update(AuthUser $authUser, DevelopmentPartner $developmentPartner): bool
    {
        return $authUser->can('Update:DevelopmentPartner');
    }

    public function delete(AuthUser $authUser, DevelopmentPartner $developmentPartner): bool
    {
        return $authUser->can('Delete:DevelopmentPartner');
    }

    public function restore(AuthUser $authUser, DevelopmentPartner $developmentPartner): bool
    {
        return $authUser->can('Restore:DevelopmentPartner');
    }

    public function forceDelete(AuthUser $authUser, DevelopmentPartner $developmentPartner): bool
    {
        return $authUser->can('ForceDelete:DevelopmentPartner');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:DevelopmentPartner');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:DevelopmentPartner');
    }

    public function replicate(AuthUser $authUser, DevelopmentPartner $developmentPartner): bool
    {
        return $authUser->can('Replicate:DevelopmentPartner');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:DevelopmentPartner');
    }

}
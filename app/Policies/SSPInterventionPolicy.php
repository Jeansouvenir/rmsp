<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\SspIntervention;
use Illuminate\Auth\Access\HandlesAuthorization;

class SspInterventionPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:SspIntervention');
    }

    public function view(AuthUser $authUser, SspIntervention $sspIntervention): bool
    {
        return $authUser->can('View:SspIntervention');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:SspIntervention');
    }

    public function update(AuthUser $authUser, SspIntervention $sspIntervention): bool
    {
        return $authUser->can('Update:SspIntervention');
    }

    public function delete(AuthUser $authUser, SspIntervention $sspIntervention): bool
    {
        return $authUser->can('Delete:SspIntervention');
    }

    public function restore(AuthUser $authUser, SspIntervention $sspIntervention): bool
    {
        return $authUser->can('Restore:SspIntervention');
    }

    public function forceDelete(AuthUser $authUser, SspIntervention $sspIntervention): bool
    {
        return $authUser->can('ForceDelete:SspIntervention');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:SspIntervention');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:SspIntervention');
    }

    public function replicate(AuthUser $authUser, SspIntervention $sspIntervention): bool
    {
        return $authUser->can('Replicate:SspIntervention');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:SspIntervention');
    }

}
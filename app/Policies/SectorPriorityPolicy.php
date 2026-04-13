<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\SectorPriority;
use Illuminate\Auth\Access\HandlesAuthorization;

class SectorPriorityPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:SectorPriority');
    }

    public function view(AuthUser $authUser, SectorPriority $sectorPriority): bool
    {
        return $authUser->can('View:SectorPriority');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:SectorPriority');
    }

    public function update(AuthUser $authUser, SectorPriority $sectorPriority): bool
    {
        return $authUser->can('Update:SectorPriority');
    }

    public function delete(AuthUser $authUser, SectorPriority $sectorPriority): bool
    {
        return $authUser->can('Delete:SectorPriority');
    }

    public function restore(AuthUser $authUser, SectorPriority $sectorPriority): bool
    {
        return $authUser->can('Restore:SectorPriority');
    }

    public function forceDelete(AuthUser $authUser, SectorPriority $sectorPriority): bool
    {
        return $authUser->can('ForceDelete:SectorPriority');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:SectorPriority');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:SectorPriority');
    }

    public function replicate(AuthUser $authUser, SectorPriority $sectorPriority): bool
    {
        return $authUser->can('Replicate:SectorPriority');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:SectorPriority');
    }

}
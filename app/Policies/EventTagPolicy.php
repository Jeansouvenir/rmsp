<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\EventTag;
use Illuminate\Auth\Access\HandlesAuthorization;

class EventTagPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:EventTag');
    }

    public function view(AuthUser $authUser, EventTag $eventTag): bool
    {
        return $authUser->can('View:EventTag');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:EventTag');
    }

    public function update(AuthUser $authUser, EventTag $eventTag): bool
    {
        return $authUser->can('Update:EventTag');
    }

    public function delete(AuthUser $authUser, EventTag $eventTag): bool
    {
        return $authUser->can('Delete:EventTag');
    }

    public function restore(AuthUser $authUser, EventTag $eventTag): bool
    {
        return $authUser->can('Restore:EventTag');
    }

    public function forceDelete(AuthUser $authUser, EventTag $eventTag): bool
    {
        return $authUser->can('ForceDelete:EventTag');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:EventTag');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:EventTag');
    }

    public function replicate(AuthUser $authUser, EventTag $eventTag): bool
    {
        return $authUser->can('Replicate:EventTag');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:EventTag');
    }

}
<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\ProgressReport;
use Illuminate\Auth\Access\HandlesAuthorization;

class ProgressReportPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:ProgressReport');
    }

    public function view(AuthUser $authUser, ProgressReport $progressReport): bool
    {
        return $authUser->can('View:ProgressReport');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:ProgressReport');
    }

    public function update(AuthUser $authUser, ProgressReport $progressReport): bool
    {
        return $authUser->can('Update:ProgressReport');
    }

    public function delete(AuthUser $authUser, ProgressReport $progressReport): bool
    {
        return $authUser->can('Delete:ProgressReport');
    }

    public function restore(AuthUser $authUser, ProgressReport $progressReport): bool
    {
        return $authUser->can('Restore:ProgressReport');
    }

    public function forceDelete(AuthUser $authUser, ProgressReport $progressReport): bool
    {
        return $authUser->can('ForceDelete:ProgressReport');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:ProgressReport');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:ProgressReport');
    }

    public function replicate(AuthUser $authUser, ProgressReport $progressReport): bool
    {
        return $authUser->can('Replicate:ProgressReport');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:ProgressReport');
    }

}
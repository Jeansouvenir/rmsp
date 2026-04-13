<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\DocumentRecordTag;
use Illuminate\Auth\Access\HandlesAuthorization;

class DocumentRecordTagPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:DocumentRecordTag');
    }

    public function view(AuthUser $authUser, DocumentRecordTag $documentRecordTag): bool
    {
        return $authUser->can('View:DocumentRecordTag');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:DocumentRecordTag');
    }

    public function update(AuthUser $authUser, DocumentRecordTag $documentRecordTag): bool
    {
        return $authUser->can('Update:DocumentRecordTag');
    }

    public function delete(AuthUser $authUser, DocumentRecordTag $documentRecordTag): bool
    {
        return $authUser->can('Delete:DocumentRecordTag');
    }

    public function restore(AuthUser $authUser, DocumentRecordTag $documentRecordTag): bool
    {
        return $authUser->can('Restore:DocumentRecordTag');
    }

    public function forceDelete(AuthUser $authUser, DocumentRecordTag $documentRecordTag): bool
    {
        return $authUser->can('ForceDelete:DocumentRecordTag');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:DocumentRecordTag');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:DocumentRecordTag');
    }

    public function replicate(AuthUser $authUser, DocumentRecordTag $documentRecordTag): bool
    {
        return $authUser->can('Replicate:DocumentRecordTag');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:DocumentRecordTag');
    }

}
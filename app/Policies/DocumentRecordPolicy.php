<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\DocumentRecord;
use Illuminate\Auth\Access\HandlesAuthorization;

class DocumentRecordPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:DocumentRecord');
    }

    public function view(AuthUser $authUser, DocumentRecord $documentRecord): bool
    {
        return $authUser->can('View:DocumentRecord');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:DocumentRecord');
    }

    public function update(AuthUser $authUser, DocumentRecord $documentRecord): bool
    {
        return $authUser->can('Update:DocumentRecord');
    }

    public function delete(AuthUser $authUser, DocumentRecord $documentRecord): bool
    {
        return $authUser->can('Delete:DocumentRecord');
    }

    public function restore(AuthUser $authUser, DocumentRecord $documentRecord): bool
    {
        return $authUser->can('Restore:DocumentRecord');
    }

    public function forceDelete(AuthUser $authUser, DocumentRecord $documentRecord): bool
    {
        return $authUser->can('ForceDelete:DocumentRecord');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:DocumentRecord');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:DocumentRecord');
    }

    public function replicate(AuthUser $authUser, DocumentRecord $documentRecord): bool
    {
        return $authUser->can('Replicate:DocumentRecord');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:DocumentRecord');
    }

}
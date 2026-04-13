<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\DocumentRecordCategory;
use Illuminate\Auth\Access\HandlesAuthorization;

class DocumentRecordCategoryPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:DocumentRecordCategory');
    }

    public function view(AuthUser $authUser, DocumentRecordCategory $documentRecordCategory): bool
    {
        return $authUser->can('View:DocumentRecordCategory');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:DocumentRecordCategory');
    }

    public function update(AuthUser $authUser, DocumentRecordCategory $documentRecordCategory): bool
    {
        return $authUser->can('Update:DocumentRecordCategory');
    }

    public function delete(AuthUser $authUser, DocumentRecordCategory $documentRecordCategory): bool
    {
        return $authUser->can('Delete:DocumentRecordCategory');
    }

    public function restore(AuthUser $authUser, DocumentRecordCategory $documentRecordCategory): bool
    {
        return $authUser->can('Restore:DocumentRecordCategory');
    }

    public function forceDelete(AuthUser $authUser, DocumentRecordCategory $documentRecordCategory): bool
    {
        return $authUser->can('ForceDelete:DocumentRecordCategory');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:DocumentRecordCategory');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:DocumentRecordCategory');
    }

    public function replicate(AuthUser $authUser, DocumentRecordCategory $documentRecordCategory): bool
    {
        return $authUser->can('Replicate:DocumentRecordCategory');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:DocumentRecordCategory');
    }

}
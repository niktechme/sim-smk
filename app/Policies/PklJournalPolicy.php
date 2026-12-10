<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\PklJournal;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class PklJournalPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:PklJournal');
    }

    public function view(AuthUser $authUser, PklJournal $pklJournal): bool
    {
        return $authUser->can('View:PklJournal');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:PklJournal');
    }

    public function update(AuthUser $authUser, PklJournal $pklJournal): bool
    {
        return $authUser->can('Update:PklJournal');
    }

    public function delete(AuthUser $authUser, PklJournal $pklJournal): bool
    {
        return $authUser->can('Delete:PklJournal');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:PklJournal');
    }

    public function restore(AuthUser $authUser, PklJournal $pklJournal): bool
    {
        return $authUser->can('Restore:PklJournal');
    }

    public function forceDelete(AuthUser $authUser, PklJournal $pklJournal): bool
    {
        return $authUser->can('ForceDelete:PklJournal');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:PklJournal');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:PklJournal');
    }

    public function replicate(AuthUser $authUser, PklJournal $pklJournal): bool
    {
        return $authUser->can('Replicate:PklJournal');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:PklJournal');
    }
}

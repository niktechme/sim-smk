<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Partnership;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class PartnershipPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Partnership');
    }

    public function view(AuthUser $authUser, Partnership $partnership): bool
    {
        return $authUser->can('View:Partnership');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Partnership');
    }

    public function update(AuthUser $authUser, Partnership $partnership): bool
    {
        return $authUser->can('Update:Partnership');
    }

    public function delete(AuthUser $authUser, Partnership $partnership): bool
    {
        return $authUser->can('Delete:Partnership');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Partnership');
    }

    public function restore(AuthUser $authUser, Partnership $partnership): bool
    {
        return $authUser->can('Restore:Partnership');
    }

    public function forceDelete(AuthUser $authUser, Partnership $partnership): bool
    {
        return $authUser->can('ForceDelete:Partnership');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Partnership');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Partnership');
    }

    public function replicate(AuthUser $authUser, Partnership $partnership): bool
    {
        return $authUser->can('Replicate:Partnership');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Partnership');
    }
}

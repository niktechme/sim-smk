<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class UserPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:User');
    }

    public function view(AuthUser $authUser, User $targetUser): bool
    {
        if ($targetUser->isSuperAdminPlatform() && ! $this->isSuperAdminPlatform($authUser)) {
            return false;
        }

        return $authUser->can('View:User');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:User');
    }

    public function update(AuthUser $authUser, User $targetUser): bool
    {
        if ($targetUser->is($authUser)) {
            return false;
        }

        if ($targetUser->isSuperAdminPlatform() && ! $this->isSuperAdminPlatform($authUser)) {
            return false;
        }

        return $authUser->can('Update:User');
    }

    public function delete(AuthUser $authUser, User $targetUser): bool
    {
        if ($targetUser->is($authUser)) {
            return false;
        }

        if ($targetUser->isSuperAdminPlatform() && ! $this->isSuperAdminPlatform($authUser)) {
            return false;
        }

        return $authUser->can('Delete:User');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:User');
    }

    public function restore(AuthUser $authUser, User $targetUser): bool
    {
        if ($targetUser->is($authUser)) {
            return false;
        }

        if ($targetUser->isSuperAdminPlatform() && ! $this->isSuperAdminPlatform($authUser)) {
            return false;
        }

        return $authUser->can('Restore:User');
    }

    public function forceDelete(AuthUser $authUser, User $targetUser): bool
    {
        if ($targetUser->is($authUser)) {
            return false;
        }

        if ($targetUser->isSuperAdminPlatform() && ! $this->isSuperAdminPlatform($authUser)) {
            return false;
        }

        return $authUser->can('ForceDelete:User');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:User');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:User');
    }

    public function replicate(AuthUser $authUser, User $targetUser): bool
    {
        if ($targetUser->isSuperAdminPlatform() && ! $this->isSuperAdminPlatform($authUser)) {
            return false;
        }

        return $authUser->can('Replicate:User');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:User');
    }

    protected function isSuperAdminPlatform(AuthUser $authUser): bool
    {
        return $authUser instanceof User && $authUser->isSuperAdminPlatform();
    }
}

<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\SchoolModule;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class SchoolModulePolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:SchoolModule');
    }

    public function view(AuthUser $authUser, SchoolModule $schoolModule): bool
    {
        return $authUser->can('View:SchoolModule');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:SchoolModule');
    }

    public function update(AuthUser $authUser, SchoolModule $schoolModule): bool
    {
        return $authUser->can('Update:SchoolModule');
    }

    public function delete(AuthUser $authUser, SchoolModule $schoolModule): bool
    {
        return $authUser->can('Delete:SchoolModule');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:SchoolModule');
    }

    public function restore(AuthUser $authUser, SchoolModule $schoolModule): bool
    {
        return $authUser->can('Restore:SchoolModule');
    }

    public function forceDelete(AuthUser $authUser, SchoolModule $schoolModule): bool
    {
        return $authUser->can('ForceDelete:SchoolModule');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:SchoolModule');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:SchoolModule');
    }

    public function replicate(AuthUser $authUser, SchoolModule $schoolModule): bool
    {
        return $authUser->can('Replicate:SchoolModule');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:SchoolModule');
    }
}

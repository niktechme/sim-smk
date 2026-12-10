<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\ExpertiseProgram;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class ExpertiseProgramPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:ExpertiseProgram');
    }

    public function view(AuthUser $authUser, ExpertiseProgram $expertiseProgram): bool
    {
        return $authUser->can('View:ExpertiseProgram');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:ExpertiseProgram');
    }

    public function update(AuthUser $authUser, ExpertiseProgram $expertiseProgram): bool
    {
        return $authUser->can('Update:ExpertiseProgram');
    }

    public function delete(AuthUser $authUser, ExpertiseProgram $expertiseProgram): bool
    {
        return $authUser->can('Delete:ExpertiseProgram');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:ExpertiseProgram');
    }

    public function restore(AuthUser $authUser, ExpertiseProgram $expertiseProgram): bool
    {
        return $authUser->can('Restore:ExpertiseProgram');
    }

    public function forceDelete(AuthUser $authUser, ExpertiseProgram $expertiseProgram): bool
    {
        return $authUser->can('ForceDelete:ExpertiseProgram');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:ExpertiseProgram');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:ExpertiseProgram');
    }

    public function replicate(AuthUser $authUser, ExpertiseProgram $expertiseProgram): bool
    {
        return $authUser->can('Replicate:ExpertiseProgram');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:ExpertiseProgram');
    }
}

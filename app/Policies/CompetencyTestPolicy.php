<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\CompetencyTest;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class CompetencyTestPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:CompetencyTest');
    }

    public function view(AuthUser $authUser, CompetencyTest $competencyTest): bool
    {
        return $authUser->can('View:CompetencyTest');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:CompetencyTest');
    }

    public function update(AuthUser $authUser, CompetencyTest $competencyTest): bool
    {
        return $authUser->can('Update:CompetencyTest');
    }

    public function delete(AuthUser $authUser, CompetencyTest $competencyTest): bool
    {
        return $authUser->can('Delete:CompetencyTest');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:CompetencyTest');
    }

    public function restore(AuthUser $authUser, CompetencyTest $competencyTest): bool
    {
        return $authUser->can('Restore:CompetencyTest');
    }

    public function forceDelete(AuthUser $authUser, CompetencyTest $competencyTest): bool
    {
        return $authUser->can('ForceDelete:CompetencyTest');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:CompetencyTest');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:CompetencyTest');
    }

    public function replicate(AuthUser $authUser, CompetencyTest $competencyTest): bool
    {
        return $authUser->can('Replicate:CompetencyTest');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:CompetencyTest');
    }
}

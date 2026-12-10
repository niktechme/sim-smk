<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\CompetencyScheme;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class CompetencySchemePolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:CompetencyScheme');
    }

    public function view(AuthUser $authUser, CompetencyScheme $competencyScheme): bool
    {
        return $authUser->can('View:CompetencyScheme');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:CompetencyScheme');
    }

    public function update(AuthUser $authUser, CompetencyScheme $competencyScheme): bool
    {
        return $authUser->can('Update:CompetencyScheme');
    }

    public function delete(AuthUser $authUser, CompetencyScheme $competencyScheme): bool
    {
        return $authUser->can('Delete:CompetencyScheme');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:CompetencyScheme');
    }

    public function restore(AuthUser $authUser, CompetencyScheme $competencyScheme): bool
    {
        return $authUser->can('Restore:CompetencyScheme');
    }

    public function forceDelete(AuthUser $authUser, CompetencyScheme $competencyScheme): bool
    {
        return $authUser->can('ForceDelete:CompetencyScheme');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:CompetencyScheme');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:CompetencyScheme');
    }

    public function replicate(AuthUser $authUser, CompetencyScheme $competencyScheme): bool
    {
        return $authUser->can('Replicate:CompetencyScheme');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:CompetencyScheme');
    }
}

<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\CocurricularDimension;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class CocurricularDimensionPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:CocurricularDimension');
    }

    public function view(AuthUser $authUser, CocurricularDimension $cocurricularDimension): bool
    {
        return $authUser->can('View:CocurricularDimension');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:CocurricularDimension');
    }

    public function update(AuthUser $authUser, CocurricularDimension $cocurricularDimension): bool
    {
        return $authUser->can('Update:CocurricularDimension');
    }

    public function delete(AuthUser $authUser, CocurricularDimension $cocurricularDimension): bool
    {
        return $authUser->can('Delete:CocurricularDimension');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:CocurricularDimension');
    }

    public function restore(AuthUser $authUser, CocurricularDimension $cocurricularDimension): bool
    {
        return $authUser->can('Restore:CocurricularDimension');
    }

    public function forceDelete(AuthUser $authUser, CocurricularDimension $cocurricularDimension): bool
    {
        return $authUser->can('ForceDelete:CocurricularDimension');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:CocurricularDimension');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:CocurricularDimension');
    }

    public function replicate(AuthUser $authUser, CocurricularDimension $cocurricularDimension): bool
    {
        return $authUser->can('Replicate:CocurricularDimension');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:CocurricularDimension');
    }
}

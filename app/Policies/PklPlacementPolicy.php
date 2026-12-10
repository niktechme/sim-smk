<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\PklPlacement;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class PklPlacementPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:PklPlacement');
    }

    public function view(AuthUser $authUser, PklPlacement $pklPlacement): bool
    {
        return $authUser->can('View:PklPlacement');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:PklPlacement');
    }

    public function update(AuthUser $authUser, PklPlacement $pklPlacement): bool
    {
        return $authUser->can('Update:PklPlacement');
    }

    public function delete(AuthUser $authUser, PklPlacement $pklPlacement): bool
    {
        return $authUser->can('Delete:PklPlacement');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:PklPlacement');
    }

    public function restore(AuthUser $authUser, PklPlacement $pklPlacement): bool
    {
        return $authUser->can('Restore:PklPlacement');
    }

    public function forceDelete(AuthUser $authUser, PklPlacement $pklPlacement): bool
    {
        return $authUser->can('ForceDelete:PklPlacement');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:PklPlacement');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:PklPlacement');
    }

    public function replicate(AuthUser $authUser, PklPlacement $pklPlacement): bool
    {
        return $authUser->can('Replicate:PklPlacement');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:PklPlacement');
    }
}

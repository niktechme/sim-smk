<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\ConsumableMaterial;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class ConsumableMaterialPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:ConsumableMaterial');
    }

    public function view(AuthUser $authUser, ConsumableMaterial $consumableMaterial): bool
    {
        return $authUser->can('View:ConsumableMaterial');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:ConsumableMaterial');
    }

    public function update(AuthUser $authUser, ConsumableMaterial $consumableMaterial): bool
    {
        return $authUser->can('Update:ConsumableMaterial');
    }

    public function delete(AuthUser $authUser, ConsumableMaterial $consumableMaterial): bool
    {
        return $authUser->can('Delete:ConsumableMaterial');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:ConsumableMaterial');
    }

    public function restore(AuthUser $authUser, ConsumableMaterial $consumableMaterial): bool
    {
        return $authUser->can('Restore:ConsumableMaterial');
    }

    public function forceDelete(AuthUser $authUser, ConsumableMaterial $consumableMaterial): bool
    {
        return $authUser->can('ForceDelete:ConsumableMaterial');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:ConsumableMaterial');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:ConsumableMaterial');
    }

    public function replicate(AuthUser $authUser, ConsumableMaterial $consumableMaterial): bool
    {
        return $authUser->can('Replicate:ConsumableMaterial');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:ConsumableMaterial');
    }
}

<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\ConsumableUsage;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class ConsumableUsagePolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:ConsumableUsage');
    }

    public function view(AuthUser $authUser, ConsumableUsage $consumableUsage): bool
    {
        return $authUser->can('View:ConsumableUsage');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:ConsumableUsage');
    }

    public function update(AuthUser $authUser, ConsumableUsage $consumableUsage): bool
    {
        return $authUser->can('Update:ConsumableUsage');
    }

    public function delete(AuthUser $authUser, ConsumableUsage $consumableUsage): bool
    {
        return $authUser->can('Delete:ConsumableUsage');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:ConsumableUsage');
    }

    public function restore(AuthUser $authUser, ConsumableUsage $consumableUsage): bool
    {
        return $authUser->can('Restore:ConsumableUsage');
    }

    public function forceDelete(AuthUser $authUser, ConsumableUsage $consumableUsage): bool
    {
        return $authUser->can('ForceDelete:ConsumableUsage');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:ConsumableUsage');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:ConsumableUsage');
    }

    public function replicate(AuthUser $authUser, ConsumableUsage $consumableUsage): bool
    {
        return $authUser->can('Replicate:ConsumableUsage');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:ConsumableUsage');
    }
}

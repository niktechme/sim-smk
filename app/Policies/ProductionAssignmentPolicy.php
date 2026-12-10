<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\ProductionAssignment;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class ProductionAssignmentPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:ProductionAssignment');
    }

    public function view(AuthUser $authUser, ProductionAssignment $productionAssignment): bool
    {
        return $authUser->can('View:ProductionAssignment');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:ProductionAssignment');
    }

    public function update(AuthUser $authUser, ProductionAssignment $productionAssignment): bool
    {
        return $authUser->can('Update:ProductionAssignment');
    }

    public function delete(AuthUser $authUser, ProductionAssignment $productionAssignment): bool
    {
        return $authUser->can('Delete:ProductionAssignment');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:ProductionAssignment');
    }

    public function restore(AuthUser $authUser, ProductionAssignment $productionAssignment): bool
    {
        return $authUser->can('Restore:ProductionAssignment');
    }

    public function forceDelete(AuthUser $authUser, ProductionAssignment $productionAssignment): bool
    {
        return $authUser->can('ForceDelete:ProductionAssignment');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:ProductionAssignment');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:ProductionAssignment');
    }

    public function replicate(AuthUser $authUser, ProductionAssignment $productionAssignment): bool
    {
        return $authUser->can('Replicate:ProductionAssignment');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:ProductionAssignment');
    }
}

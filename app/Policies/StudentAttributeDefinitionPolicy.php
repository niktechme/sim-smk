<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\StudentAttributeDefinition;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class StudentAttributeDefinitionPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:StudentAttributeDefinition');
    }

    public function view(AuthUser $authUser, StudentAttributeDefinition $studentAttributeDefinition): bool
    {
        return $authUser->can('View:StudentAttributeDefinition');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:StudentAttributeDefinition');
    }

    public function update(AuthUser $authUser, StudentAttributeDefinition $studentAttributeDefinition): bool
    {
        return $authUser->can('Update:StudentAttributeDefinition');
    }

    public function delete(AuthUser $authUser, StudentAttributeDefinition $studentAttributeDefinition): bool
    {
        return $authUser->can('Delete:StudentAttributeDefinition');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:StudentAttributeDefinition');
    }

    public function restore(AuthUser $authUser, StudentAttributeDefinition $studentAttributeDefinition): bool
    {
        return $authUser->can('Restore:StudentAttributeDefinition');
    }

    public function forceDelete(AuthUser $authUser, StudentAttributeDefinition $studentAttributeDefinition): bool
    {
        return $authUser->can('ForceDelete:StudentAttributeDefinition');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:StudentAttributeDefinition');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:StudentAttributeDefinition');
    }

    public function replicate(AuthUser $authUser, StudentAttributeDefinition $studentAttributeDefinition): bool
    {
        return $authUser->can('Replicate:StudentAttributeDefinition');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:StudentAttributeDefinition');
    }
}

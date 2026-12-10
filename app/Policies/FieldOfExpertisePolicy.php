<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\FieldOfExpertise;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class FieldOfExpertisePolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:FieldOfExpertise');
    }

    public function view(AuthUser $authUser, FieldOfExpertise $fieldOfExpertise): bool
    {
        return $authUser->can('View:FieldOfExpertise');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:FieldOfExpertise');
    }

    public function update(AuthUser $authUser, FieldOfExpertise $fieldOfExpertise): bool
    {
        return $authUser->can('Update:FieldOfExpertise');
    }

    public function delete(AuthUser $authUser, FieldOfExpertise $fieldOfExpertise): bool
    {
        return $authUser->can('Delete:FieldOfExpertise');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:FieldOfExpertise');
    }

    public function restore(AuthUser $authUser, FieldOfExpertise $fieldOfExpertise): bool
    {
        return $authUser->can('Restore:FieldOfExpertise');
    }

    public function forceDelete(AuthUser $authUser, FieldOfExpertise $fieldOfExpertise): bool
    {
        return $authUser->can('ForceDelete:FieldOfExpertise');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:FieldOfExpertise');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:FieldOfExpertise');
    }

    public function replicate(AuthUser $authUser, FieldOfExpertise $fieldOfExpertise): bool
    {
        return $authUser->can('Replicate:FieldOfExpertise');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:FieldOfExpertise');
    }
}

<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\ExpertiseConcentration;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class ExpertiseConcentrationPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:ExpertiseConcentration');
    }

    public function view(AuthUser $authUser, ExpertiseConcentration $expertiseConcentration): bool
    {
        return $authUser->can('View:ExpertiseConcentration');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:ExpertiseConcentration');
    }

    public function update(AuthUser $authUser, ExpertiseConcentration $expertiseConcentration): bool
    {
        return $authUser->can('Update:ExpertiseConcentration');
    }

    public function delete(AuthUser $authUser, ExpertiseConcentration $expertiseConcentration): bool
    {
        return $authUser->can('Delete:ExpertiseConcentration');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:ExpertiseConcentration');
    }

    public function restore(AuthUser $authUser, ExpertiseConcentration $expertiseConcentration): bool
    {
        return $authUser->can('Restore:ExpertiseConcentration');
    }

    public function forceDelete(AuthUser $authUser, ExpertiseConcentration $expertiseConcentration): bool
    {
        return $authUser->can('ForceDelete:ExpertiseConcentration');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:ExpertiseConcentration');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:ExpertiseConcentration');
    }

    public function replicate(AuthUser $authUser, ExpertiseConcentration $expertiseConcentration): bool
    {
        return $authUser->can('Replicate:ExpertiseConcentration');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:ExpertiseConcentration');
    }
}

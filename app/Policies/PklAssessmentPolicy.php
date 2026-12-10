<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\PklAssessment;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class PklAssessmentPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:PklAssessment');
    }

    public function view(AuthUser $authUser, PklAssessment $pklAssessment): bool
    {
        return $authUser->can('View:PklAssessment');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:PklAssessment');
    }

    public function update(AuthUser $authUser, PklAssessment $pklAssessment): bool
    {
        return $authUser->can('Update:PklAssessment');
    }

    public function delete(AuthUser $authUser, PklAssessment $pklAssessment): bool
    {
        return $authUser->can('Delete:PklAssessment');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:PklAssessment');
    }

    public function restore(AuthUser $authUser, PklAssessment $pklAssessment): bool
    {
        return $authUser->can('Restore:PklAssessment');
    }

    public function forceDelete(AuthUser $authUser, PklAssessment $pklAssessment): bool
    {
        return $authUser->can('ForceDelete:PklAssessment');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:PklAssessment');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:PklAssessment');
    }

    public function replicate(AuthUser $authUser, PklAssessment $pklAssessment): bool
    {
        return $authUser->can('Replicate:PklAssessment');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:PklAssessment');
    }
}

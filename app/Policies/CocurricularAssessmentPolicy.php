<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\CocurricularAssessment;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class CocurricularAssessmentPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:CocurricularAssessment');
    }

    public function view(AuthUser $authUser, CocurricularAssessment $cocurricularAssessment): bool
    {
        return $authUser->can('View:CocurricularAssessment');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:CocurricularAssessment');
    }

    public function update(AuthUser $authUser, CocurricularAssessment $cocurricularAssessment): bool
    {
        return $authUser->can('Update:CocurricularAssessment');
    }

    public function delete(AuthUser $authUser, CocurricularAssessment $cocurricularAssessment): bool
    {
        return $authUser->can('Delete:CocurricularAssessment');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:CocurricularAssessment');
    }

    public function restore(AuthUser $authUser, CocurricularAssessment $cocurricularAssessment): bool
    {
        return $authUser->can('Restore:CocurricularAssessment');
    }

    public function forceDelete(AuthUser $authUser, CocurricularAssessment $cocurricularAssessment): bool
    {
        return $authUser->can('ForceDelete:CocurricularAssessment');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:CocurricularAssessment');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:CocurricularAssessment');
    }

    public function replicate(AuthUser $authUser, CocurricularAssessment $cocurricularAssessment): bool
    {
        return $authUser->can('Replicate:CocurricularAssessment');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:CocurricularAssessment');
    }
}

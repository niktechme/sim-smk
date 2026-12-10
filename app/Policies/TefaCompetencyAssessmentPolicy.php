<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\TefaCompetencyAssessment;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class TefaCompetencyAssessmentPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:TefaCompetencyAssessment');
    }

    public function view(AuthUser $authUser, TefaCompetencyAssessment $tefaCompetencyAssessment): bool
    {
        return $authUser->can('View:TefaCompetencyAssessment');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:TefaCompetencyAssessment');
    }

    public function update(AuthUser $authUser, TefaCompetencyAssessment $tefaCompetencyAssessment): bool
    {
        return $authUser->can('Update:TefaCompetencyAssessment');
    }

    public function delete(AuthUser $authUser, TefaCompetencyAssessment $tefaCompetencyAssessment): bool
    {
        return $authUser->can('Delete:TefaCompetencyAssessment');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:TefaCompetencyAssessment');
    }

    public function restore(AuthUser $authUser, TefaCompetencyAssessment $tefaCompetencyAssessment): bool
    {
        return $authUser->can('Restore:TefaCompetencyAssessment');
    }

    public function forceDelete(AuthUser $authUser, TefaCompetencyAssessment $tefaCompetencyAssessment): bool
    {
        return $authUser->can('ForceDelete:TefaCompetencyAssessment');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:TefaCompetencyAssessment');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:TefaCompetencyAssessment');
    }

    public function replicate(AuthUser $authUser, TefaCompetencyAssessment $tefaCompetencyAssessment): bool
    {
        return $authUser->can('Replicate:TefaCompetencyAssessment');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:TefaCompetencyAssessment');
    }
}

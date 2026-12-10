<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\CompetencyTestParticipant;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class CompetencyTestParticipantPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:CompetencyTestParticipant');
    }

    public function view(AuthUser $authUser, CompetencyTestParticipant $competencyTestParticipant): bool
    {
        return $authUser->can('View:CompetencyTestParticipant');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:CompetencyTestParticipant');
    }

    public function update(AuthUser $authUser, CompetencyTestParticipant $competencyTestParticipant): bool
    {
        return $authUser->can('Update:CompetencyTestParticipant');
    }

    public function delete(AuthUser $authUser, CompetencyTestParticipant $competencyTestParticipant): bool
    {
        return $authUser->can('Delete:CompetencyTestParticipant');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:CompetencyTestParticipant');
    }

    public function restore(AuthUser $authUser, CompetencyTestParticipant $competencyTestParticipant): bool
    {
        return $authUser->can('Restore:CompetencyTestParticipant');
    }

    public function forceDelete(AuthUser $authUser, CompetencyTestParticipant $competencyTestParticipant): bool
    {
        return $authUser->can('ForceDelete:CompetencyTestParticipant');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:CompetencyTestParticipant');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:CompetencyTestParticipant');
    }

    public function replicate(AuthUser $authUser, CompetencyTestParticipant $competencyTestParticipant): bool
    {
        return $authUser->can('Replicate:CompetencyTestParticipant');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:CompetencyTestParticipant');
    }
}

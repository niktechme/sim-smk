<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\MonitoringVisit;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class MonitoringVisitPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:MonitoringVisit');
    }

    public function view(AuthUser $authUser, MonitoringVisit $monitoringVisit): bool
    {
        return $authUser->can('View:MonitoringVisit');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:MonitoringVisit');
    }

    public function update(AuthUser $authUser, MonitoringVisit $monitoringVisit): bool
    {
        return $authUser->can('Update:MonitoringVisit');
    }

    public function delete(AuthUser $authUser, MonitoringVisit $monitoringVisit): bool
    {
        return $authUser->can('Delete:MonitoringVisit');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:MonitoringVisit');
    }

    public function restore(AuthUser $authUser, MonitoringVisit $monitoringVisit): bool
    {
        return $authUser->can('Restore:MonitoringVisit');
    }

    public function forceDelete(AuthUser $authUser, MonitoringVisit $monitoringVisit): bool
    {
        return $authUser->can('ForceDelete:MonitoringVisit');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:MonitoringVisit');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:MonitoringVisit');
    }

    public function replicate(AuthUser $authUser, MonitoringVisit $monitoringVisit): bool
    {
        return $authUser->can('Replicate:MonitoringVisit');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:MonitoringVisit');
    }
}

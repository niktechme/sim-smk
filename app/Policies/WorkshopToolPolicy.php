<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\WorkshopTool;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class WorkshopToolPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:WorkshopTool');
    }

    public function view(AuthUser $authUser, WorkshopTool $workshopTool): bool
    {
        return $authUser->can('View:WorkshopTool');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:WorkshopTool');
    }

    public function update(AuthUser $authUser, WorkshopTool $workshopTool): bool
    {
        return $authUser->can('Update:WorkshopTool');
    }

    public function delete(AuthUser $authUser, WorkshopTool $workshopTool): bool
    {
        return $authUser->can('Delete:WorkshopTool');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:WorkshopTool');
    }

    public function restore(AuthUser $authUser, WorkshopTool $workshopTool): bool
    {
        return $authUser->can('Restore:WorkshopTool');
    }

    public function forceDelete(AuthUser $authUser, WorkshopTool $workshopTool): bool
    {
        return $authUser->can('ForceDelete:WorkshopTool');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:WorkshopTool');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:WorkshopTool');
    }

    public function replicate(AuthUser $authUser, WorkshopTool $workshopTool): bool
    {
        return $authUser->can('Replicate:WorkshopTool');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:WorkshopTool');
    }
}

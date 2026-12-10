<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\LessonSchedule;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class LessonSchedulePolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:LessonSchedule');
    }

    public function view(AuthUser $authUser, LessonSchedule $lessonSchedule): bool
    {
        return $authUser->can('View:LessonSchedule');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:LessonSchedule');
    }

    public function update(AuthUser $authUser, LessonSchedule $lessonSchedule): bool
    {
        if ($lessonSchedule->academicYear?->is_closed && ! $this->isSuperAdminPlatform($authUser)) {
            return false;
        }

        return $authUser->can('Update:LessonSchedule');
    }

    public function delete(AuthUser $authUser, LessonSchedule $lessonSchedule): bool
    {
        if ($lessonSchedule->academicYear?->is_closed && ! $this->isSuperAdminPlatform($authUser)) {
            return false;
        }

        return $authUser->can('Delete:LessonSchedule');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:LessonSchedule');
    }

    public function restore(AuthUser $authUser, LessonSchedule $lessonSchedule): bool
    {
        return $authUser->can('Restore:LessonSchedule');
    }

    public function forceDelete(AuthUser $authUser, LessonSchedule $lessonSchedule): bool
    {
        if ($lessonSchedule->academicYear?->is_closed && ! $this->isSuperAdminPlatform($authUser)) {
            return false;
        }

        return $authUser->can('ForceDelete:LessonSchedule');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:LessonSchedule');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:LessonSchedule');
    }

    public function replicate(AuthUser $authUser, LessonSchedule $lessonSchedule): bool
    {
        if ($lessonSchedule->academicYear?->is_closed && ! $this->isSuperAdminPlatform($authUser)) {
            return false;
        }

        return $authUser->can('Replicate:LessonSchedule');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:LessonSchedule');
    }

    protected function isSuperAdminPlatform(AuthUser $authUser): bool
    {
        return $authUser instanceof User && $authUser->isSuperAdminPlatform();
    }
}

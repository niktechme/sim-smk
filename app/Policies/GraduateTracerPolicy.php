<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\GraduateTracer;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class GraduateTracerPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:GraduateTracer');
    }

    public function view(AuthUser $authUser, GraduateTracer $graduateTracer): bool
    {
        return $authUser->can('View:GraduateTracer');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:GraduateTracer');
    }

    public function update(AuthUser $authUser, GraduateTracer $graduateTracer): bool
    {
        return $authUser->can('Update:GraduateTracer');
    }

    public function delete(AuthUser $authUser, GraduateTracer $graduateTracer): bool
    {
        return $authUser->can('Delete:GraduateTracer');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:GraduateTracer');
    }

    public function restore(AuthUser $authUser, GraduateTracer $graduateTracer): bool
    {
        return $authUser->can('Restore:GraduateTracer');
    }

    public function forceDelete(AuthUser $authUser, GraduateTracer $graduateTracer): bool
    {
        return $authUser->can('ForceDelete:GraduateTracer');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:GraduateTracer');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:GraduateTracer');
    }

    public function replicate(AuthUser $authUser, GraduateTracer $graduateTracer): bool
    {
        return $authUser->can('Replicate:GraduateTracer');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:GraduateTracer');
    }
}

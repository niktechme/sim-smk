<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\StudentBill;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class StudentBillPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:StudentBill');
    }

    public function view(AuthUser $authUser, StudentBill $studentBill): bool
    {
        return $authUser->can('View:StudentBill');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:StudentBill');
    }

    public function update(AuthUser $authUser, StudentBill $studentBill): bool
    {
        return $authUser->can('Update:StudentBill');
    }

    public function delete(AuthUser $authUser, StudentBill $studentBill): bool
    {
        return $authUser->can('Delete:StudentBill');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:StudentBill');
    }

    public function restore(AuthUser $authUser, StudentBill $studentBill): bool
    {
        return $authUser->can('Restore:StudentBill');
    }

    public function forceDelete(AuthUser $authUser, StudentBill $studentBill): bool
    {
        return $authUser->can('ForceDelete:StudentBill');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:StudentBill');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:StudentBill');
    }

    public function replicate(AuthUser $authUser, StudentBill $studentBill): bool
    {
        return $authUser->can('Replicate:StudentBill');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:StudentBill');
    }
}

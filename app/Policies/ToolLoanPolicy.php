<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\ToolLoan;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class ToolLoanPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:ToolLoan');
    }

    public function view(AuthUser $authUser, ToolLoan $toolLoan): bool
    {
        return $authUser->can('View:ToolLoan');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:ToolLoan');
    }

    public function update(AuthUser $authUser, ToolLoan $toolLoan): bool
    {
        return $authUser->can('Update:ToolLoan');
    }

    public function delete(AuthUser $authUser, ToolLoan $toolLoan): bool
    {
        return $authUser->can('Delete:ToolLoan');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:ToolLoan');
    }

    public function restore(AuthUser $authUser, ToolLoan $toolLoan): bool
    {
        return $authUser->can('Restore:ToolLoan');
    }

    public function forceDelete(AuthUser $authUser, ToolLoan $toolLoan): bool
    {
        return $authUser->can('ForceDelete:ToolLoan');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:ToolLoan');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:ToolLoan');
    }

    public function replicate(AuthUser $authUser, ToolLoan $toolLoan): bool
    {
        return $authUser->can('Replicate:ToolLoan');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:ToolLoan');
    }
}

<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\TefaOrder;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class TefaOrderPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:TefaOrder');
    }

    public function view(AuthUser $authUser, TefaOrder $tefaOrder): bool
    {
        return $authUser->can('View:TefaOrder');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:TefaOrder');
    }

    public function update(AuthUser $authUser, TefaOrder $tefaOrder): bool
    {
        return $authUser->can('Update:TefaOrder');
    }

    public function delete(AuthUser $authUser, TefaOrder $tefaOrder): bool
    {
        return $authUser->can('Delete:TefaOrder');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:TefaOrder');
    }

    public function restore(AuthUser $authUser, TefaOrder $tefaOrder): bool
    {
        return $authUser->can('Restore:TefaOrder');
    }

    public function forceDelete(AuthUser $authUser, TefaOrder $tefaOrder): bool
    {
        return $authUser->can('ForceDelete:TefaOrder');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:TefaOrder');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:TefaOrder');
    }

    public function replicate(AuthUser $authUser, TefaOrder $tefaOrder): bool
    {
        return $authUser->can('Replicate:TefaOrder');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:TefaOrder');
    }
}

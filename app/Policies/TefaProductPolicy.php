<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\TefaProduct;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class TefaProductPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:TefaProduct');
    }

    public function view(AuthUser $authUser, TefaProduct $tefaProduct): bool
    {
        return $authUser->can('View:TefaProduct');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:TefaProduct');
    }

    public function update(AuthUser $authUser, TefaProduct $tefaProduct): bool
    {
        return $authUser->can('Update:TefaProduct');
    }

    public function delete(AuthUser $authUser, TefaProduct $tefaProduct): bool
    {
        return $authUser->can('Delete:TefaProduct');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:TefaProduct');
    }

    public function restore(AuthUser $authUser, TefaProduct $tefaProduct): bool
    {
        return $authUser->can('Restore:TefaProduct');
    }

    public function forceDelete(AuthUser $authUser, TefaProduct $tefaProduct): bool
    {
        return $authUser->can('ForceDelete:TefaProduct');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:TefaProduct');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:TefaProduct');
    }

    public function replicate(AuthUser $authUser, TefaProduct $tefaProduct): bool
    {
        return $authUser->can('Replicate:TefaProduct');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:TefaProduct');
    }
}

<?php

namespace App\Policies;

use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class ColoniaPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Colonia');
    }

    public function view(AuthUser $authUser): bool
    {
        return $authUser->can('View:Colonia');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Colonia');
    }

    public function update(AuthUser $authUser): bool
    {
        return $authUser->can('Update:Colonia');
    }

    public function delete(AuthUser $authUser): bool
    {
        return $authUser->can('Delete:Colonia');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Colonia');
    }

    public function restore(AuthUser $authUser): bool
    {
        return $authUser->can('Restore:Colonia');
    }

    public function forceDelete(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDelete:Colonia');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Colonia');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Colonia');
    }

    public function replicate(AuthUser $authUser): bool
    {
        return $authUser->can('Replicate:Colonia');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Colonia');
    }
}

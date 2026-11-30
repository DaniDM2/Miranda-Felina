<?php

namespace App\Policies;

use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class GatoPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Gato');
    }

    public function view(AuthUser $authUser): bool
    {
        return $authUser->can('View:Gato');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Gato');
    }

    public function update(AuthUser $authUser): bool
    {
        return $authUser->can('Update:Gato');
    }

    public function delete(AuthUser $authUser): bool
    {
        return $authUser->can('Delete:Gato');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Gato');
    }

    public function restore(AuthUser $authUser): bool
    {
        return $authUser->can('Restore:Gato');
    }

    public function forceDelete(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDelete:Gato');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Gato');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Gato');
    }

    public function replicate(AuthUser $authUser): bool
    {
        return $authUser->can('Replicate:Gato');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Gato');
    }
}

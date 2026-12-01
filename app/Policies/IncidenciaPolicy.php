<?php

namespace App\Policies;

use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class IncidenciaPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Incidencia');
    }

    public function view(AuthUser $authUser): bool
    {
        return $authUser->can('View:Incidencia');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Incidencia');
    }

    public function update(AuthUser $authUser): bool
    {
        return $authUser->can('Update:Incidencia');
    }

    public function delete(AuthUser $authUser): bool
    {
        return $authUser->can('Delete:Incidencia');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Incidencia');
    }

    public function restore(AuthUser $authUser): bool
    {
        return $authUser->can('Restore:Incidencia');
    }

    public function forceDelete(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDelete:Incidencia');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Incidencia');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Incidencia');
    }

    public function replicate(AuthUser $authUser): bool
    {
        return $authUser->can('Replicate:Incidencia');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Incidencia');
    }
}

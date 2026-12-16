<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * One policy shape for every admin resource: a permission to see it, one to change it and one to delete it.
 * Super admins pass every check through the Gate::before hook in AppServiceProvider.
 */
abstract class AreaPolicy
{
    abstract protected function viewPermission(): string;

    abstract protected function managePermission(): string;

    abstract protected function deletePermission(): string;

    public function viewAny(User $user): bool
    {
        return $user->can($this->viewPermission());
    }

    public function view(User $user, Model $record): bool
    {
        return $user->can($this->viewPermission());
    }

    public function create(User $user): bool
    {
        return $user->can($this->managePermission());
    }

    public function update(User $user, Model $record): bool
    {
        return $user->can($this->managePermission());
    }

    public function reorder(User $user): bool
    {
        return $user->can($this->managePermission());
    }

    public function delete(User $user, Model $record): bool
    {
        return $user->can($this->deletePermission());
    }

    public function deleteAny(User $user): bool
    {
        return $user->can($this->deletePermission());
    }

    public function restore(User $user, Model $record): bool
    {
        return $user->can($this->deletePermission());
    }

    public function restoreAny(User $user): bool
    {
        return $user->can($this->deletePermission());
    }

    /** Permanent deletion is for super admins only. */
    public function forceDelete(User $user, Model $record): bool
    {
        return false;
    }

    public function forceDeleteAny(User $user): bool
    {
        return false;
    }
}

<?php

namespace App\Policies;

use App\Models\User;
use App\Support\Permissions;
use Illuminate\Database\Eloquent\Model;

class UserPolicy extends AreaPolicy
{
    protected function viewPermission(): string
    {
        return Permissions::USERS_VIEW;
    }

    protected function managePermission(): string
    {
        return Permissions::USERS_MANAGE;
    }

    protected function deletePermission(): string
    {
        return Permissions::USERS_MANAGE;
    }

    /** Nobody deletes their own account from the panel. */
    public function delete(User $user, Model $record): bool
    {
        return parent::delete($user, $record) && ! $record->is($user);
    }
}

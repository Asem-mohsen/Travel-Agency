<?php

namespace App\Policies;

use App\Models\User;
use App\Support\Permissions;
use Illuminate\Database\Eloquent\Model;

/** Bookings, trip requests and inquiries. Sales agents only reach records assigned to them or still unassigned. */
abstract class SalesPolicy extends AreaPolicy
{
    protected function viewPermission(): string
    {
        return Permissions::SALES_VIEW;
    }

    protected function managePermission(): string
    {
        return Permissions::SALES_UPDATE;
    }

    protected function deletePermission(): string
    {
        return Permissions::SALES_DELETE;
    }

    public function view(User $user, Model $record): bool
    {
        return parent::view($user, $record) && $this->canReach($user, $record);
    }

    public function update(User $user, Model $record): bool
    {
        return parent::update($user, $record) && $this->canReach($user, $record);
    }

    /** Customers create these from the website; staff record them only through the booking form. */
    public function create(User $user): bool
    {
        return $user->can(Permissions::SALES_ASSIGN);
    }

    public function assign(User $user): bool
    {
        return $user->can(Permissions::SALES_ASSIGN);
    }

    private function canReach(User $user, Model $record): bool
    {
        return $user->can(Permissions::SALES_VIEW_ALL)
            || $record->assigned_to === null
            || $record->assigned_to === $user->id;
    }
}

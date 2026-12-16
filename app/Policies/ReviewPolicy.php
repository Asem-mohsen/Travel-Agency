<?php

namespace App\Policies;

use App\Models\User;
use App\Support\Permissions;

class ReviewPolicy extends AreaPolicy
{
    protected function viewPermission(): string
    {
        return Permissions::REVIEWS_VIEW;
    }

    protected function managePermission(): string
    {
        return Permissions::REVIEWS_MODERATE;
    }

    protected function deletePermission(): string
    {
        return Permissions::REVIEWS_DELETE;
    }

    public function moderate(User $user): bool
    {
        return $user->can(Permissions::REVIEWS_MODERATE);
    }
}

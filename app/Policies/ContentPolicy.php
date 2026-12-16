<?php

namespace App\Policies;

use App\Support\Permissions;

abstract class ContentPolicy extends AreaPolicy
{
    protected function viewPermission(): string
    {
        return Permissions::CONTENT_MANAGE;
    }

    protected function managePermission(): string
    {
        return Permissions::CONTENT_MANAGE;
    }

    protected function deletePermission(): string
    {
        return Permissions::CONTENT_DELETE;
    }
}

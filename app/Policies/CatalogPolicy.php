<?php

namespace App\Policies;

use App\Support\Permissions;

abstract class CatalogPolicy extends AreaPolicy
{
    protected function viewPermission(): string
    {
        return Permissions::CATALOG_VIEW;
    }

    protected function managePermission(): string
    {
        return Permissions::CATALOG_MANAGE;
    }

    protected function deletePermission(): string
    {
        return Permissions::CATALOG_DELETE;
    }
}

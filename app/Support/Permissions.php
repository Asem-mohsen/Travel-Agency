<?php

namespace App\Support;

/** Permission and role names. Roles are seeded; permissions per role can be changed later in the database. */
final class Permissions
{
    public const SALES_VIEW = 'sales.view';

    public const SALES_VIEW_ALL = 'sales.view_all';

    public const SALES_UPDATE = 'sales.update';

    public const SALES_ASSIGN = 'sales.assign';

    public const SALES_DELETE = 'sales.delete';

    public const CATALOG_VIEW = 'catalog.view';

    public const CATALOG_MANAGE = 'catalog.manage';

    public const CATALOG_DELETE = 'catalog.delete';

    public const REVIEWS_VIEW = 'reviews.view';

    public const REVIEWS_MODERATE = 'reviews.moderate';

    public const REVIEWS_DELETE = 'reviews.delete';

    public const CONTENT_MANAGE = 'content.manage';

    public const CONTENT_DELETE = 'content.delete';

    public const SETTINGS_VIEW = 'settings.view';

    public const SETTINGS_MANAGE = 'settings.manage';

    public const USERS_VIEW = 'users.view';

    public const USERS_MANAGE = 'users.manage';

    public const ROLE_SUPER_ADMIN = 'super_admin';

    public const ROLE_MANAGER = 'manager';

    public const ROLE_SALES_AGENT = 'sales_agent';

    public const ROLE_CONTENT_EDITOR = 'content_editor';

    /** @return list<string> */
    public static function all(): array
    {
        return array_values(array_filter(
            (new \ReflectionClass(self::class))->getConstants(),
            fn (string $value, string $name) => ! str_starts_with($name, 'ROLE_'),
            ARRAY_FILTER_USE_BOTH,
        ));
    }

    /** @return array<string, list<string>> role => permissions */
    public static function roles(): array
    {
        $all = self::all();

        return [
            self::ROLE_SUPER_ADMIN => $all,
            self::ROLE_MANAGER => array_values(array_diff($all, [self::SETTINGS_MANAGE, self::USERS_MANAGE])),
            self::ROLE_SALES_AGENT => [self::SALES_VIEW, self::SALES_UPDATE, self::CATALOG_VIEW, self::REVIEWS_VIEW],
            self::ROLE_CONTENT_EDITOR => [
                self::CATALOG_VIEW, self::CATALOG_MANAGE, self::CATALOG_DELETE,
                self::REVIEWS_VIEW, self::REVIEWS_MODERATE, self::REVIEWS_DELETE,
                self::CONTENT_MANAGE, self::CONTENT_DELETE,
            ],
        ];
    }
}

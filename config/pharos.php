<?php

return [
    // Admins must enrol an authenticator app before using the panel.
    'admin_mfa_required' => (bool) env('ADMIN_MFA_REQUIRED', true),

    'locales' => ['en' => 'English', 'ar' => 'العربية'],

    'rtl_locales' => ['ar'],

    /*
    | First super admin, created by `php artisan db:seed --class=AdminUserSeeder`.
    | Leave the password empty to have a strong one generated and printed once.
    */
    'admin' => [
        'email' => env('ADMIN_EMAIL', 'admin@pharos.test'),
        'password' => env('ADMIN_PASSWORD'),
    ],
];

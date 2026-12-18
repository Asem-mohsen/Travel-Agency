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
        'email' => env('ADMIN_EMAIL', 'admin@pharos.com'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    /*
    | "Get a website like this" button shown beside the WhatsApp button, for
    | visitors of the demo who want their own site. Turn it off for a client.
    */
    'demo_cta' => [
        'enabled' => (bool) env('DEMO_CTA_ENABLED', true),
        // Where website requests from the popup form are emailed.
        'email' => env('DEMO_CTA_EMAIL', 'info@pyraven.com'),
    ],
];

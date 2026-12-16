<?php

return [
    // Admins must enrol an authenticator app before using the panel.
    'admin_mfa_required' => (bool) env('ADMIN_MFA_REQUIRED', true),

    'locales' => ['en' => 'English', 'ar' => 'العربية'],

    'rtl_locales' => ['ar'],
];

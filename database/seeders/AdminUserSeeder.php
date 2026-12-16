<?php

namespace Database\Seeders;

use App\Models\User;
use App\Support\Permissions;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    /** Creates the first super admin from ADMIN_EMAIL / ADMIN_PASSWORD. A random password is generated and printed when none is set. */
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@pharos.test');
        $password = env('ADMIN_PASSWORD') ?: Str::password(20);

        $user = User::firstOrCreate(['email' => $email], [
            'name' => 'Pharos Admin',
            'password' => $password,
            'email_verified_at' => now(),
        ]);

        $user->assignRole(Permissions::ROLE_SUPER_ADMIN);

        if ($user->wasRecentlyCreated && ! env('ADMIN_PASSWORD')) {
            $this->command?->warn("Super admin {$email} created with a generated password: {$password}");
        }
    }
}

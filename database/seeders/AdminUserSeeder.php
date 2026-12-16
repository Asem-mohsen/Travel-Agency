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
        $email = config('pharos.admin.email');
        $password = config('pharos.admin.password') ?: Str::password(20);

        $user = User::firstOrCreate(['email' => $email], [
            'name' => 'Pharos Admin',
            'password' => $password,
            'email_verified_at' => now(),
        ]);

        $user->assignRole(Permissions::ROLE_SUPER_ADMIN);

        if ($user->wasRecentlyCreated && ! config('pharos.admin.password')) {
            $this->command?->warn("Super admin {$email} created with a generated password: {$password}");
        }
    }
}

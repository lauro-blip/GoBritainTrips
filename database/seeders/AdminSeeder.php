<?php

namespace Database\Seeders;

use App\Models\AdminUser;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /** Creates the first admin from ADMIN_SEED_EMAIL / ADMIN_SEED_PASSWORD. Never hard-code credentials. */
    public function run(): void
    {
        $email = env('ADMIN_SEED_EMAIL');
        $password = env('ADMIN_SEED_PASSWORD');

        if (! $email || ! $password) {
            $this->command?->warn('ADMIN_SEED_EMAIL / ADMIN_SEED_PASSWORD not set in .env: no admin user created.');

            return;
        }

        AdminUser::firstOrCreate(['email' => $email], ['name' => 'Admin', 'password' => $password]);
    }
}

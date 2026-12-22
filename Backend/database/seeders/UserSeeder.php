<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminPassword = config('portfolio.admin_password');

        if (filled($adminPassword)) {
            User::firstOrCreate(
                ['email' => config('portfolio.admin_email')],
                [
                    'name' => 'SOKTHEA CHHUM',
                    'password' => Hash::make($adminPassword),
                    'role' => 'admin',
                    'avatar' => null,
                    'avatars' => null,
                ]
            );
        } else {
            $this->command?->warn('Admin account skipped: set PORTFOLIO_ADMIN_PASSWORD in the server environment.');
        }

        if (! app()->environment('production')) {
            User::factory(10)->create(['role' => 'visitor']);
        }
    }
}
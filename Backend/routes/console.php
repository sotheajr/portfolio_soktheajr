<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('portfolio:create-admin {email}', function (string $email) {
    if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $this->error('Enter a valid admin email address.');
        return 1;
    }

    $existing = User::where('email', $email)->first();
    if ($existing && $existing->role !== 'admin') {
        $this->error('This email already belongs to a non-admin account.');
        return 1;
    }

    $password = $this->secret('Admin password (12 to 72 characters)');
    $confirmation = $this->secret('Confirm admin password');

    if (! is_string($password) || strlen($password) < 12 || strlen($password) > 72) {
        $this->error('Password must contain 12 to 72 characters.');
        return 1;
    }

    if (! is_string($confirmation) || ! hash_equals($password, $confirmation)) {
        $this->error('Passwords did not match.');
        return 1;
    }

    $admin = $existing ?? new User(['email' => $email]);
    $admin->fill([
        'name' => 'SOKTHEA CHHUM',
        'password' => Hash::make($password),
        'role' => 'admin',
        'is_verified' => true,
    ]);
    $admin->email_verified_at = now();
    $admin->save();

    $this->info("Admin ready: {$email}");
    return 0;
})->purpose('Create or update the portfolio admin using a hidden password prompt');

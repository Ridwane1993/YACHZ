<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('yachz.admin_email');
        $password = config('yachz.admin_password');

        if (! $email || ! $password || User::query()->where('is_admin', true)->exists()) {
            return;
        }

        User::create([
            'name' => 'YACHZ Admin',
            'email' => $email,
            'password' => $password,
            'is_admin' => true,
            'is_super_admin' => true,
        ]);
    }
}

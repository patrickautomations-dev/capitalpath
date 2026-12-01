<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (! $email || ! $password) {
            return;
        }

        $admin = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'CapitalPath Admin',
                'fname' => 'CapitalPath',
                'lname' => 'Admin',
                'username' => 'admin',
                'password' => Hash::make($password),
            ]
        );

        $admin->forceFill(['is_admin' => true])->save();
    }
}

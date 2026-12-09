<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'capitalpath@gmail.com');
        $password = env('ADMIN_PASSWORD', 'Test@1234');

        $admin = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'CapitalPath Admin',
                'fname' => 'CapitalPath',
                'lname' => 'Admin',
                'username' => 'capitalpath',
                'password' => Hash::make($password),
            ]
        );

        $admin->forceFill(['is_admin' => true])->save();
    }
}

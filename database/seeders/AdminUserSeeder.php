<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@spmb.com'],
            [
                'name' => 'Admin SPMB',
                'password' => Hash::make('marana'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'panitia@spmb.com'],
            [
                'name' => 'Panitia Ta’aruf',
                'password' => Hash::make('marana'),
                'role' => 'panitia',
            ]
        );
    }
}

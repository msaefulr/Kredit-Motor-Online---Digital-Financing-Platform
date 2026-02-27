<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MasterAdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'masteradmin@kreditmotor.test'],
            [
                'name' => 'MASTER ADMIN',
                'password' => Hash::make('password123'),
                'role' => 'master_admin',
            ]
        );
    }
}
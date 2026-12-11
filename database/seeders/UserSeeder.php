<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin_desa'],
            [
                'nama_lengkap' => 'Administrator Desa',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );
    }
}


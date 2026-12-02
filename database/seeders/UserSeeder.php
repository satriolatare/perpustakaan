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
        ['email' => 'admin@gmail.com'],
        [
            'name' => 'Admin',
            'password' => Hash::make('123'),
            'role' => 'admin',
        ]
    );

    User::updateOrCreate(
        ['email' => 'anggota@gmail.com'],
        [
            'name' => 'Anggota Contoh',
            'password' => Hash::make('123'),
            'role' => 'anggota',
        ]
    );
}
}
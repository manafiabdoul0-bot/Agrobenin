<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@agrobenin.bj',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'phone' => '0000000000', // Ajout du champ phone
        ]);
    }
}
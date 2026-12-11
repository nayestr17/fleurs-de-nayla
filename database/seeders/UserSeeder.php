<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@fleurs.com'],
            [
                'name' => 'Admin Fleurs de Nayla',
                'password' => 'NaylaAdmin#2026',
                'role' => 'admin',
            ]
        );
    }
}
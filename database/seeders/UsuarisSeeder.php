<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuarisSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'gestor@empresa.com'],
            [
                'name' => 'gestor',
                'email' => 'gestor@empresa.com',
                'password' => Hash::make('1234'),
                'role' => 'Gestor',
            ]
        );

        User::updateOrCreate(
            ['email' => 'consultor@empresa.com'],
            [
                'name' => 'consultor',
                'email' => 'consultor@empresa.com',
                'password' => Hash::make('1234'),
                'role' => 'Consultor',
            ]
        );
    }
}
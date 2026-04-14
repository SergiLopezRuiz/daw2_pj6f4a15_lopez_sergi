<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsuarisAmbRolesSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'name' => 'gestor',
                'role' => 'Gestor',
                'email' => 'gestor@empresa.com',
                'password' => Hash::make('Gestor1234!'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'consultor',
                'role' => 'Consultor',
                'email' => 'consultor@empresa.com',
                'password' => Hash::make('Consultor1234!'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}

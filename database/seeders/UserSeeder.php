<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Departamento;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $ti = Departamento::where('codigo', '60209')->first();
        $rh = Departamento::where('codigo', '04031002')->first();

        // Admin
        User::create([
            'name' => 'Administrador Geral',
            'email' => 'admin@empresa.com',
            're' => '9001',
            'password' => Hash::make('senha123'),
            'role' => 'admin',
            'ativo' => true
        ]);

        // Portaria
        User::create([
            'name' => 'Operador Portaria',
            'email' => 'portaria@empresa.com',
            're' => '9002',
            'password' => Hash::make('senha123'),
            'role' => 'portaria',
            'ativo' => true
        ]);

        // RH
        User::create([
            'name' => 'Analista de RH',
            'email' => 'rh@empresa.com',
            're' => '9003',
            'password' => Hash::make('senha123'),
            'role' => 'rh',
            'ativo' => true
        ]);

        // Supervisor
        User::create([
            'name' => 'Supervisor TI',
            'email' => 'supervisor@empresa.com',
            're' => '9004',
            'password' => Hash::make('senha123'),
            'role' => 'supervisor',
            'departamento_id' => $ti?->id,
            'ativo' => true
        ]);

        // Colaborador comum / Usuário básico
        User::create([
            'name' => 'Colaborador Comum',
            'email' => 'comum@empresa.com',
            're' => '9005',
            'password' => Hash::make('senha123'),
            'role' => 'comum',
            'departamento_id' => $rh?->id,
            'ativo' => true
        ]);
    }
}

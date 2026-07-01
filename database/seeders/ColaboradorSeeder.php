<?php

namespace Database\Seeders;

use App\Models\Colaborador;
use App\Models\Departamento;
use Illuminate\Database\Seeder;

class ColaboradorSeeder extends Seeder
{
    public function run(): void
    {
        $ti = Departamento::where('codigo', '60209')->first();
        $rh = Departamento::where('codigo', '04031002')->first();
        $fin = Departamento::where('codigo', '24001007')->first();

        // Colaboradores de TI
        Colaborador::create([
            're' => '1001',
            'nome' => 'GABRIEL SILVA',
            'email' => 'gabriel@empresa.com',
            'departamento_id' => $ti?->id,
            'ativo' => true
        ]);

        Colaborador::create([
            're' => '1002',
            'nome' => 'RODRIGO MARTINS',
            'email' => 'rodrigo@empresa.com',
            'departamento_id' => $ti?->id,
            'ativo' => true
        ]);

        // Colaboradores de RH
        Colaborador::create([
            're' => '2001',
            'nome' => 'ANA JULIA SOUZA',
            'email' => 'ana@empresa.com',
            'departamento_id' => $rh?->id,
            'ativo' => true
        ]);

        Colaborador::create([
            're' => '2002',
            'nome' => 'CARLOS HERRERA',
            'email' => 'carlos@empresa.com',
            'departamento_id' => $rh?->id,
            'ativo' => true
        ]);

        // Colaboradores do Financeiro
        Colaborador::create([
            're' => '3001',
            'nome' => 'PATRICIA COSTA',
            'email' => 'patricia@empresa.com',
            'departamento_id' => $fin?->id,
            'ativo' => true
        ]);

        Colaborador::create([
            're' => '3002',
            'nome' => 'BRUNO ALMEIDA',
            'email' => 'bruno@empresa.com',
            'departamento_id' => $fin?->id,
            'ativo' => true
        ]);
    }
}

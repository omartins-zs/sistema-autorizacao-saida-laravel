<?php

namespace Database\Seeders;

use App\Models\Departamento;
use Illuminate\Database\Seeder;

class DepartamentoSeeder extends Seeder
{
    public function run(): void
    {
        Departamento::create([
            'codigo' => '60209', // Código visto no controller original (CI)
            'descricao' => 'TECNOLOGIA DA INFORMACAO',
            'ativo' => true
        ]);

        Departamento::create([
            'codigo' => '04031002', // Outro código visto no original
            'descricao' => 'RECURSOS HUMANOS',
            'ativo' => true
        ]);

        Departamento::create([
            'codigo' => '24001007', // Outro código visto no original
            'descricao' => 'FINANCEIRO',
            'ativo' => true
        ]);

        Departamento::create([
            'codigo' => '10101',
            'descricao' => 'ADMINISTRATIVO',
            'ativo' => true
        ]);

        Departamento::create([
            'codigo' => '10202',
            'descricao' => 'LOGISTICA / PORTARIA',
            'ativo' => true
        ]);
    }
}

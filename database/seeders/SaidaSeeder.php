<?php

namespace Database\Seeders;

use App\Models\AutorizacaoSaida;
use App\Models\AutorizacaoSaidaAssinatura;
use App\Models\Colaborador;
use App\Models\Departamento;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class SaidaSeeder extends Seeder
{
    public function run(): void
    {
        $ti = Departamento::where('codigo', '60209')->first();
        $rh = Departamento::where('codigo', '04031002')->first();
        $fin = Departamento::where('codigo', '24001007')->first();

        // 1. Saída Cadastrada Hoje (Aguardando Liberação da Portaria)
        $saida1 = AutorizacaoSaida::create([
            're' => '1001',
            'nome' => 'GABRIEL SILVA',
            'departamento_id' => $ti?->id,
            'departamento_codigo' => $ti?->codigo,
            're_autorizador' => '9004',
            'nome_autorizador' => 'Supervisor TI',
            'tipo_saida' => 1, // A Serviço
            'saida_retorno' => 1, // Com Retorno
            'obs' => 'Reunião externa de suporte no CD central.',
            'hora_saida' => null,
            'hora_retorno' => null,
            'status' => 0, // Pendente
            'user_id' => 4, // Supervisor
            'created_at' => Carbon::now()->subMinutes(30)
        ]);

        AutorizacaoSaidaAssinatura::create([
            'autorizacao_saida_id' => $saida1->id_controle_saida,
            're' => '9004',
            'nome' => 'Supervisor TI',
            'data' => Carbon::now()->subMinutes(30),
            'status' => 1 // Autorizou Saída
        ]);

        // 2. Saída Liberada Hoje (Colaborador em trânsito)
        $saida2 = AutorizacaoSaida::create([
            're' => '2001',
            'nome' => 'ANA JULIA SOUZA',
            'departamento_id' => $rh?->id,
            'departamento_codigo' => $rh?->codigo,
            're_autorizador' => '9003',
            'nome_autorizador' => 'Analista de RH',
            'tipo_saida' => 0, // Particular
            'saida_retorno' => 1, // Com Retorno
            'obs' => 'Consulta médica agendada.',
            'hora_saida' => Carbon::now()->subHours(2),
            'hora_retorno' => null,
            'status' => 0, // Em Saída
            'user_id' => 3, // RH
            'created_at' => Carbon::now()->subHours(2)->subMinutes(15)
        ]);

        AutorizacaoSaidaAssinatura::create([
            'autorizacao_saida_id' => $saida2->id_controle_saida,
            're' => '9003',
            'nome' => 'Analista de RH',
            'data' => Carbon::now()->subHours(2)->subMinutes(15),
            'status' => 1
        ]);

        AutorizacaoSaidaAssinatura::create([
            'autorizacao_saida_id' => $saida2->id_controle_saida,
            're' => '9002',
            'nome' => 'Operador Portaria',
            'data' => Carbon::now()->subHours(2),
            'status' => 2 // Liberou Saída
        ]);

        // 3. Saída Concluída (Retornou há 1 dia)
        $saida3 = AutorizacaoSaida::create([
            're' => '3001',
            'nome' => 'PATRICIA COSTA',
            'departamento_id' => $fin?->id,
            'departamento_codigo' => $fin?->codigo,
            're_autorizador' => '9001',
            'nome_autorizador' => 'Administrador Geral',
            'tipo_saida' => 1, // A Serviço
            'saida_retorno' => 1, // Com Retorno
            'obs' => 'Ir ao banco resolver pendências cadastrais da empresa.',
            'hora_saida' => Carbon::now()->subDay()->subHours(4),
            'hora_retorno' => Carbon::now()->subDay()->subHours(2),
            'status' => 1, // Retornou
            'user_id' => 1, // Admin
            'created_at' => Carbon::now()->subDay()->subHours(4)->subMinutes(10)
        ]);

        AutorizacaoSaidaAssinatura::create([
            'autorizacao_saida_id' => $saida3->id_controle_saida,
            're' => '9001',
            'nome' => 'Administrador Geral',
            'data' => Carbon::now()->subDay()->subHours(4)->subMinutes(10),
            'status' => 1
        ]);

        AutorizacaoSaidaAssinatura::create([
            'autorizacao_saida_id' => $saida3->id_controle_saida,
            're' => '9002',
            'nome' => 'Operador Portaria',
            'data' => Carbon::now()->subDay()->subHours(4),
            'status' => 2
        ]);

        AutorizacaoSaidaAssinatura::create([
            'autorizacao_saida_id' => $saida3->id_controle_saida,
            're' => '9002',
            'nome' => 'Operador Portaria',
            'data' => Carbon::now()->subDay()->subHours(2),
            'status' => 3 // Confirmou Retorno
        ]);

        // 4. Saída Concluída (Sem Retorno - Direto para Casa há 2 dias)
        $saida4 = AutorizacaoSaida::create([
            're' => '1002',
            'nome' => 'RODRIGO MARTINS',
            'departamento_id' => $ti?->id,
            'departamento_codigo' => $ti?->codigo,
            're_autorizador' => '9004',
            'nome_autorizador' => 'Supervisor TI',
            'tipo_saida' => 0, // Particular
            'saida_retorno' => 0, // Sem Retorno
            'obs' => 'Liberado mais cedo para acompanhamento familiar.',
            'hora_saida' => Carbon::now()->subDays(2)->subHours(5),
            'hora_retorno' => null,
            'status' => 2, // Sem Retorno (finalizado)
            'user_id' => 4, // Supervisor
            'created_at' => Carbon::now()->subDays(2)->subHours(55)
        ]);

        AutorizacaoSaidaAssinatura::create([
            'autorizacao_saida_id' => $saida4->id_controle_saida,
            're' => '9004',
            'nome' => 'Supervisor TI',
            'data' => Carbon::now()->subDays(2)->subHours(55),
            'status' => 1
        ]);

        AutorizacaoSaidaAssinatura::create([
            'autorizacao_saida_id' => $saida4->id_controle_saida,
            're' => '9002',
            'nome' => 'Operador Portaria',
            'data' => Carbon::now()->subDays(2)->subHours(5),
            'status' => 2
        ]);
    }
}

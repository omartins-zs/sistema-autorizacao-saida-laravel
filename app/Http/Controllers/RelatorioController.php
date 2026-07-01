<?php

namespace App\Http\Controllers;

use App\Models\AutorizacaoSaida;
use App\Models\Departamento;
use App\Models\Colaborador;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RelatorioController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Departamentos e colaboradores elegíveis para o filtro
        $departamentosQuery = Departamento::where('ativo', true);
        $colaboradoresQuery = Colaborador::where('ativo', true);

        if (!$user->isPortaria() && !$user->isRH()) {
            $departamentosQuery->where('id', $user->departamento_id);
            $colaboradoresQuery->where('departamento_id', $user->departamento_id);
        }

        $departamentos = $departamentosQuery->get();
        $colaboradores = $colaboradoresQuery->get();

        $saidas = collect();

        // Se houver submissão de busca
        if ($request->filled('data_inicio') && $request->filled('data_fim')) {
            $query = AutorizacaoSaida::with('departamento')
                ->whereBetween('created_at', [
                    $request->data_inicio . ' 00:00:00',
                    $request->data_fim . ' 23:59:59'
                ]);

            if (!$user->isPortaria() && !$user->isRH()) {
                $query->where('departamento_id', $user->departamento_id);
            } else {
                if ($request->filled('departamento_id')) {
                    $query->where('departamento_id', $request->departamento_id);
                }
            }

            if ($request->filled('colaborador_re')) {
                $query->where('re', $request->colaborador_re);
            }

            $saidas = $query->get();

            // Grava Auditoria da Busca
            AuditLog::create([
                'user_id' => Auth::id(),
                'action' => 'relatorio_consulta',
                'description' => "Relatório de saídas consultado no período de {$request->data_inicio} até {$request->data_fim}.",
                'payload' => $request->all(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);
        }

        return view('relatorio.index', [
            'titulo' => 'Relatório de Saídas',
            'departamentos' => $departamentos,
            'colaboradores' => $colaboradores,
            'saidas' => $saidas,
            'parametros' => $request->all(),
            'user' => $user
        ]);
    }
}

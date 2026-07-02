<?php

namespace App\Http\Controllers;

use App\Models\AutorizacaoSaida;
use App\Models\Departamento;
use App\Models\Colaborador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InicialController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // Se for admin, portaria ou rh, vê tudo. Caso contrário, filtra pelo depto do usuário.
        $query = AutorizacaoSaida::with('departamento')
            ->orderBy('id_controle_saida', 'desc');

        if (!$user->isPortaria() && !$user->isRH()) {
            $query->where('departamento_id', $user->departamento_id);
        }

        // Saídas ativas: ainda não concluídas (status = 0, que significa pendente/em saída)
        // No original do CI, a listagem mostra saídas de status 0 (Em Saída).
        $saidasAtivas = $query->where('status', 0)->get();

        // Passa os departamentos e colaboradores para os selects do modal se necessário
        // Se o usuário puder ver todos os colaboradores, busca todos. Se não, busca só do depto.
        $departamentos = Departamento::where('ativo', true);
        $colaboradores = Colaborador::where('ativo', true);

        if (!$user->isPortaria() && !$user->isRH()) {
            $departamentos->where('id', $user->departamento_id);
            $colaboradores->where('departamento_id', $user->departamento_id);
        }

        return view('inicial.index', [
            'titulo' => 'Fluxo de Saídas',
            'saidas' => $saidasAtivas,
            'departamentos' => $departamentos->get(),
            'colaboradores' => $colaboradores->get(),
            'user' => $user,
            'ultimaAtualizacao' => AutorizacaoSaida::max('updated_at') ?? now()->toDateTimeString()
        ]);
    }

    public function ultimaAtualizacao()
    {
        return response()->json([
            'ultima_atualizacao' => AutorizacaoSaida::max('updated_at') ?? now()->toDateTimeString()
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Colaborador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AutocompleteController extends Controller
{
    public function colaboradores(Request $request)
    {
        $search = $request->input('search');
        $user = Auth::user();

        if (empty($search)) {
            return response()->json([]);
        }

        $query = Colaborador::where('ativo', true)
            ->where(function ($q) use ($search) {
                $q->where('re', 'like', "%{$search}%")
                  ->orWhere('nome', 'like', "%{$search}%");
            });

        // Restrição de departamento se não for portaria/RH/admin
        if (!$user->isPortaria() && !$user->isRH()) {
            $query->where('departamento_id', $user->departamento_id);
        }

        $records = $query->limit(10)->get();

        $response = $records->map(function ($colab) {
            return [
                'value' => $colab->nome,
                'label' => "{$colab->re} - {$colab->nome}",
                're' => $colab->re
            ];
        });

        return response()->json($response);
    }
    
    // Buscar colaborador específico por ID/RE
    public function buscaColabId(Request $request)
    {
        $re = $request->input('re');
        $colab = Colaborador::where('re', $re)->where('ativo', true)->first();

        if ($colab) {
            return response()->json([
                'success' => true,
                'nome' => $colab->nome,
                'departamento_codigo' => $colab->departamento?->codigo,
                'departamento_descricao' => $colab->departamento?->descricao,
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Colaborador não encontrado']);
    }
}

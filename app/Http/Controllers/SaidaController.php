<?php

namespace App\Http\Controllers;

use App\Models\AutorizacaoSaida;
use App\Models\AutorizacaoSaidaAssinatura;
use App\Models\Colaborador;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SaidaController extends Controller
{
    // Cadastro de uma nova saída
    public function store(Request $request)
    {
        $request->validate([
            're' => 'required|string',
            'tipo_saida' => 'required|integer',
            'saida_retorno' => 'required|integer',
            're_autorizador' => 'required|string',
            'obs' => 'nullable|string',
        ]);

        $colaborador = Colaborador::where('re', $request->re)->first();
        if (!$colaborador) {
            return back()->with('error', 'Colaborador não encontrado.');
        }

        $autorizador = Colaborador::where('re', $request->re_autorizador)->first();
        $nomeAutorizador = $autorizador ? $autorizador->nome : 'N/A';

        // Cria a saída
        $saida = AutorizacaoSaida::create([
            're' => $request->re,
            'nome' => $colaborador->nome,
            'departamento_id' => $colaborador->departamento_id,
            'departamento_codigo' => $colaborador->departamento?->codigo,
            're_autorizador' => $request->re_autorizador,
            'nome_autorizador' => $nomeAutorizador,
            'tipo_saida' => $request->tipo_saida,
            'saida_retorno' => $request->saida_retorno,
            'obs' => $request->obs,
            'status' => 0, // Aguardando liberação / Em Saída
            'user_id' => Auth::id(),
        ]);

        // Grava Assinatura (1 = Autorizou Saída)
        AutorizacaoSaidaAssinatura::create([
            'autorizacao_saida_id' => $saida->id_controle_saida,
            're' => Auth::user()->re ?? 'S/RE',
            'nome' => Auth::user()->name,
            'data' => now(),
            'status' => 1
        ]);

        // Log de Auditoria Customizado
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'autorizar_saida',
            'model_type' => AutorizacaoSaida::class,
            'model_id' => $saida->id_controle_saida,
            'description' => "Saída cadastrada/autorizada para o colaborador {$colaborador->nome} (RE {$request->re}).",
            'payload' => $request->all(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent()
        ]);

        return redirect()->route('inicial')->with('success', 'Saída cadastrada com sucesso!');
    }

    // Liberação e Retorno
    public function atualizarStatus(Request $request, $id)
    {
        $saida = AutorizacaoSaida::findOrFail($id);
        $acao = $request->input('acao');
        $user = Auth::user();

        if ($acao === 'liberar_saida') {
            // Apenas portaria/admin pode liberar
            if (!$user->isPortaria()) {
                return back()->with('error', 'Sem permissão para liberar saídas.');
            }

            $saida->update([
                'hora_saida' => now(),
                // Se não tem retorno (saida_retorno == 0), muda status para 2 (Sem Retorno - Concluído)
                // Caso contrário, continua 0 (Em Saída - aguardando retorno)
                'status' => ($saida->saida_retorno == 0) ? 2 : 0,
            ]);

            // Grava Assinatura (2 = Liberou Saída)
            AutorizacaoSaidaAssinatura::create([
                'autorizacao_saida_id' => $saida->id_controle_saida,
                're' => $user->re ?? 'S/RE',
                'nome' => $user->name,
                'data' => now(),
                'status' => 2
            ]);

            AuditLog::create([
                'user_id' => Auth::id(),
                'action' => 'liberar_saida',
                'model_type' => AutorizacaoSaida::class,
                'model_id' => $saida->id_controle_saida,
                'description' => "Saída física liberada para o colaborador {$saida->nome}.",
                'payload' => ['id' => $id],
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);
        }

        if ($acao === 'confirmar_retorno') {
            $saida->update([
                'hora_retorno' => now(),
                'status' => 1, // Retornou
            ]);

            // Grava Assinatura (3 = Confirmou Retorno)
            AutorizacaoSaidaAssinatura::create([
                'autorizacao_saida_id' => $saida->id_controle_saida,
                're' => $user->re ?? 'S/RE',
                'nome' => $user->name,
                'data' => now(),
                'status' => 3
            ]);

            AuditLog::create([
                'user_id' => Auth::id(),
                'action' => 'confirmar_retorno',
                'model_type' => AutorizacaoSaida::class,
                'model_id' => $saida->id_controle_saida,
                'description' => "Retorno físico confirmado para o colaborador {$saida->nome}.",
                'payload' => ['id' => $id],
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);
        }

        return redirect()->route('inicial')->with('success', 'Status da saída atualizado!');
    }

    // Busca dados em JSON para preencher modal de edição/liberação
    public function buscaSaidaPorId($id)
    {
        $saida = AutorizacaoSaida::findOrFail($id);

        return response()->json([
            'id_controle_saida' => $saida->id_controle_saida,
            're' => $saida->re,
            'nome' => $saida->nome,
            're_autorizador' => $saida->re_autorizador,
            'nome_autorizador' => $saida->nome_autorizador,
            'tipo_saida' => $saida->tipo_saida,
            'saida_retorno' => $saida->saida_retorno,
            'obs' => $saida->obs,
            'hora_saida' => $saida->hora_saida ? $saida->hora_saida->format('Y-m-d\TH:i') : null,
            'hora_retorno' => $saida->hora_retorno ? $saida->hora_retorno->format('Y-m-d\TH:i') : null,
            'status' => $saida->status,
        ]);
    }

    // Retorna assinaturas em JSON para preencher tabela no modal
    public function buscaAssinaturas($id)
    {
        $assinaturas = AutorizacaoSaidaAssinatura::where('autorizacao_saida_id', $id)
            ->orderBy('id', 'asc')
            ->get();

        $formatted = $assinaturas->map(function ($item) {
            return [
                're' => $item->re,
                'nome' => $item->nome,
                'data' => $item->data->format('d/m/Y H:i'),
                'status_descricao' => $item->status_label,
            ];
        });

        return response()->json($formatted);
    }
}

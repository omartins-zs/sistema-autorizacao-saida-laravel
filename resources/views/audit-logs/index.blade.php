@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-black tracking-tight text-slate-900 dark:text-white">Logs de Auditoria</h1>
            <p class="text-sm font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Histórico de ações e alterações auditadas no sistema</p>
        </div>
        <span class="px-3 py-1 bg-violet-100 dark:bg-violet-950/20 text-violet-600 dark:text-violet-400 text-xs font-bold rounded-full">
            Total: {{ $logs->total() }} registros
        </span>
    </div>

    <!-- Tabela de Logs -->
    <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800">
                        <th class="p-4 text-xs font-bold uppercase tracking-wider text-slate-400">Usuário</th>
                        <th class="p-4 text-xs font-bold uppercase tracking-wider text-slate-400">Ação</th>
                        <th class="p-4 text-xs font-bold uppercase tracking-wider text-slate-400">Descrição</th>
                        <th class="p-4 text-xs font-bold uppercase tracking-wider text-slate-400">Origem & Data</th>
                        <th class="p-4 text-xs font-bold uppercase tracking-wider text-slate-400">Detalhes</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/50">
                    @forelse($logs as $log)
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-850/30 transition-all align-top">
                            <td class="p-4">
                                @if($log->user)
                                    <div class="font-bold text-slate-900 dark:text-white">{{ $log->user->name }}</div>
                                    <div class="text-xs text-slate-400 font-semibold uppercase tracking-wider">{{ $log->user->role }} | RE: {{ $log->user->re ?? 'N/A' }}</div>
                                @else
                                    <span class="text-sm font-semibold text-slate-400">Sistema / Deslogado</span>
                                @endif
                            </td>
                            <td class="p-4">
                                <span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider rounded-lg 
                                    @if(in_array($log->action, ['login', 'relatorio_consulta'])) bg-blue-500/10 text-blue-500
                                    @elseif($log->action === 'logout') bg-slate-500/10 text-slate-500
                                    @elseif($log->action === 'create' || $log->action === 'autorizar_saida') bg-emerald-500/10 text-emerald-500
                                    @elseif($log->action === 'liberar_saida' || $log->action === 'confirmar_retorno') bg-violet-500/10 text-violet-500
                                    @elseif($log->action === 'delete') bg-rose-500/10 text-rose-500
                                    @else bg-amber-500/10 text-amber-500 @endif">
                                    {{ str_replace('_', ' ', $log->action) }}
                                </span>
                            </td>
                            <td class="p-4 text-sm font-semibold text-slate-600 dark:text-slate-300 max-w-xs break-words">
                                {{ $log->description }}
                            </td>
                            <td class="p-4 text-xs font-semibold text-slate-400 dark:text-slate-500">
                                <div>IP: {{ $log->ip_address }}</div>
                                <div class="mt-1 font-bold text-slate-500 dark:text-slate-400">{{ $log->created_at->format('d/m/Y H:i:s') }}</div>
                            </td>
                            <td class="p-4">
                                @if($log->payload)
                                    <details class="group cursor-pointer">
                                        <summary class="text-xs font-bold text-violet-600 dark:text-violet-400 select-none outline-none group-open:text-slate-500">
                                            Ver Payload
                                        </summary>
                                        <div class="mt-2 p-3 bg-slate-50 dark:bg-slate-950 rounded-xl border border-slate-200 dark:border-slate-800 text-[11px] font-mono text-slate-600 dark:text-slate-400 overflow-x-auto max-w-sm">
                                            <pre>{{ json_encode($log->payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                        </div>
                                    </details>
                                @else
                                    <span class="text-xs text-slate-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-slate-400 dark:text-slate-500 font-semibold">
                                Nenhum log registrado até o momento.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Paginação -->
        @if($logs->hasPages())
            <div class="p-4 bg-slate-50 dark:bg-slate-900 border-t border-slate-200 dark:border-slate-800">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

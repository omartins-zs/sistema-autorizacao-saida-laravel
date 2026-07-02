@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div>
        <h1 class="text-3xl font-black tracking-tight text-slate-900 dark:text-white">Relatório de Saídas</h1>
        <p class="text-sm font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Histórico e filtros avançados de saídas de colaboradores</p>
    </div>

    <!-- Filtros de Busca -->
    <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm p-6">
        <form action="{{ route('relatorio.index') }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Data Inicial -->
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-2">Data Inicial</label>
                    <input 
                        type="date" 
                        name="data_inicio" 
                        value="{{ $parametros['data_inicio'] ?? '' }}" 
                        required
                        class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-violet-500 focus:border-violet-500 text-sm text-slate-700 dark:text-slate-200 transition-all outline-none"
                    />
                </div>

                <!-- Data Final -->
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-2">Data Final</label>
                    <input 
                        type="date" 
                        name="data_fim" 
                        value="{{ $parametros['data_fim'] ?? '' }}" 
                        required
                        class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-violet-500 focus:border-violet-500 text-sm text-slate-700 dark:text-slate-200 transition-all outline-none"
                    />
                </div>

                <!-- Colaborador -->
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-2">Colaborador</label>
                    <select name="colaborador_re" class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-violet-500 focus:border-violet-500 text-sm text-slate-700 dark:text-slate-200 transition-all outline-none">
                        <option value="">Todos</option>
                        @foreach($colaboradores as $colab)
                            <option value="{{ $colab->re }}" {{ isset($parametros['colaborador_re']) && $parametros['colaborador_re'] == $colab->re ? 'selected' : '' }}>
                                {{ $colab->re }} - {{ $colab->nome }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Departamento (Habilitado apenas para Portaria/RH/Admin) -->
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-2">Departamento</label>
                    <select name="departamento_id" {{ !$user->isPortaria() && !$user->isRH() ? 'disabled' : '' }} class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-violet-500 focus:border-violet-500 text-sm text-slate-700 dark:text-slate-200 transition-all outline-none {{ !$user->isPortaria() && !$user->isRH() ? 'cursor-not-allowed bg-slate-100 dark:bg-slate-850 text-slate-500' : '' }}">
                        @if($user->isPortaria() || $user->isRH())
                            <option value="">Todos</option>
                        @endif
                        @foreach($departamentos as $depto)
                            <option value="{{ $depto->id }}" {{ isset($parametros['departamento_id']) && $parametros['departamento_id'] == $depto->id ? 'selected' : '' }}>
                                {{ $depto->descricao }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Botões de Ação -->
            <div class="flex justify-end gap-3 border-t border-slate-100 dark:border-slate-800 pt-4">
                <a href="{{ route('relatorio.index') }}" class="px-5 py-3 bg-slate-200 hover:bg-slate-300 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 font-bold rounded-xl text-sm transition-all flex items-center gap-2">
                    Limpar Filtros
                </a>
                <button type="submit" class="px-5 py-3 bg-violet-600 hover:bg-violet-700 text-white font-bold rounded-xl text-sm transition-all shadow-lg shadow-violet-500/10 flex items-center gap-2">
                    <i class="fa-solid fa-search"></i> Pesquisar
                </button>
            </div>
        </form>
    </div>

    <!-- Resultados -->
    @if(isset($parametros['data_inicio']))
        
        <!-- Dashboard Gráfico de BI -->
        @if($saidas->count() > 0)
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <!-- Gráfico de Pizza (Departamentos) -->
            <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm p-6">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-wider mb-4"><i class="fa-solid fa-chart-pie text-violet-500 mr-2"></i> Saídas por Departamento</h3>
                <div class="h-64 relative w-full flex justify-center">
                    <canvas id="chartDepartamentos"></canvas>
                </div>
            </div>

            <!-- Gráfico de Barras (Horários) -->
            <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm p-6">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-wider mb-4"><i class="fa-solid fa-chart-bar text-emerald-500 mr-2"></i> Pico de Saídas (Horários)</h3>
                <div class="h-64 relative w-full">
                    <canvas id="chartHorarios"></canvas>
                </div>
            </div>
        </div>
        @endif

        <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-slate-200 dark:border-slate-800 flex flex-col sm:flex-row gap-4 justify-between items-center">
                <div class="flex items-center gap-3">
                    <h3 class="text-lg font-black text-slate-900 dark:text-white">Registros Encontrados</h3>
                    <span class="px-3 py-1 bg-violet-50 dark:bg-violet-950/20 text-violet-600 dark:text-violet-400 text-xs font-bold rounded-full">
                        Total: {{ $saidas->count() }}
                    </span>
                </div>
                
                @if($saidas->count() > 0)
                <div class="flex gap-2">
                    <a href="{{ route('relatorio.exportar', ['formato' => 'excel', 'data_inicio' => $parametros['data_inicio'], 'data_fim' => $parametros['data_fim'], 'departamento_id' => $parametros['departamento_id'] ?? '', 'colaborador_re' => $parametros['colaborador_re'] ?? '']) }}" target="_blank" class="px-4 py-2 bg-emerald-600/10 hover:bg-emerald-600/20 text-emerald-600 font-bold rounded-xl text-sm transition-all flex items-center gap-2">
                        <i class="fa-solid fa-file-excel"></i> Excel
                    </a>
                    <a href="{{ route('relatorio.exportar', ['formato' => 'pdf', 'data_inicio' => $parametros['data_inicio'], 'data_fim' => $parametros['data_fim'], 'departamento_id' => $parametros['departamento_id'] ?? '', 'colaborador_re' => $parametros['colaborador_re'] ?? '']) }}" target="_blank" class="px-4 py-2 bg-rose-600/10 hover:bg-rose-600/20 text-rose-600 font-bold rounded-xl text-sm transition-all flex items-center gap-2">
                        <i class="fa-solid fa-file-pdf"></i> PDF
                    </a>
                </div>
                @endif
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800">
                            <th class="p-4 text-xs font-bold uppercase tracking-wider text-slate-400">Nome</th>
                            <th class="p-4 text-xs font-bold uppercase tracking-wider text-slate-400">Tipo</th>
                            <th class="p-4 text-xs font-bold uppercase tracking-wider text-slate-400">Retorno</th>
                            <th class="p-4 text-xs font-bold uppercase tracking-wider text-slate-400">Horário Saída</th>
                            <th class="p-4 text-xs font-bold uppercase tracking-wider text-slate-400">Horário Retorno</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800/50">
                        @forelse($saidas as $colab)
                            <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-850/30 transition-all">
                                <td class="p-4">
                                    <div class="font-bold text-slate-900 dark:text-white">{{ $colab->nome }}</div>
                                    <div class="text-xs text-slate-400 font-semibold uppercase tracking-wider">RE: {{ $colab->re }} @if($colab->departamento) | {{ $colab->departamento->descricao }} @endif</div>
                                </td>
                                <td class="p-4">
                                    <span class="px-2.5 py-1 text-xs font-bold rounded-lg {{ $colab->tipo_saida == 1 ? 'bg-emerald-500/10 text-emerald-500' : 'bg-blue-500/10 text-blue-500' }}">
                                        {{ $colab->tipo_saida == 1 ? 'A serviço' : 'Particular' }}
                                    </span>
                                </td>
                                <td class="p-4 text-sm font-semibold">
                                    {{ $colab->saida_retorno == 1 ? 'Sim' : 'Não' }}
                                </td>
                                <td class="p-4 text-sm font-bold text-slate-600 dark:text-slate-300">
                                    {{ $colab->hora_saida ? $colab->hora_saida->format('d/m/Y H:i') : 'Não Liberado' }}
                                </td>
                                <td class="p-4 text-sm font-bold">
                                    @if($colab->saida_retorno == 0)
                                        <span class="text-slate-400">Sem Retorno</span>
                                    @else
                                        @if($colab->hora_retorno)
                                            <span class="text-emerald-500">{{ $colab->hora_retorno->format('d/m/Y H:i') }}</span>
                                        @else
                                            <span class="text-amber-500 font-bold">Ainda não retornou</span>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-8 text-center text-slate-400 dark:text-slate-500 font-semibold">
                                    Nenhum registro encontrado para os filtros selecionados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 p-8 text-center text-slate-400 dark:text-slate-500 font-semibold">
            <i class="fa-solid fa-circle-info text-2xl text-violet-500/30 mb-2 block"></i>
            Selecione um período de datas e clique em Pesquisar para exibir os dados.
        </div>
    @endif
</div>

@if(isset($parametros['data_inicio']) && $saidas->count() > 0)
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Chart.defaults.color = '#94a3b8'; // text-slate-400
            Chart.defaults.font.family = 'Outfit, sans-serif';

            // Gráfico de Departamentos (Pizza)
            const ctxDept = document.getElementById('chartDepartamentos').getContext('2d');
            const dataDept = {!! json_encode($chartDepartamentos) !!};
            
            new Chart(ctxDept, {
                type: 'doughnut',
                data: {
                    labels: Object.keys(dataDept),
                    datasets: [{
                        data: Object.values(dataDept),
                        backgroundColor: [
                            '#8b5cf6', // violet-500
                            '#10b981', // emerald-500
                            '#3b82f6', // blue-500
                            '#f59e0b', // amber-500
                            '#f43f5e', // rose-500
                            '#06b6d4', // cyan-500
                        ],
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'right',
                        }
                    }
                }
            });

            // Gráfico de Horários (Barras)
            const ctxHorarios = document.getElementById('chartHorarios').getContext('2d');
            const dataHor = {!! json_encode($chartHorarios) !!};
            
            // Formatando labels para ex: "08:00", "09:00"
            const labelsHor = Object.keys(dataHor).map(h => h + ':00');

            new Chart(ctxHorarios, {
                type: 'bar',
                data: {
                    labels: labelsHor,
                    datasets: [{
                        label: 'Qtd. Saídas',
                        data: Object.values(dataHor),
                        backgroundColor: '#10b981', // emerald-500
                        borderRadius: 6,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 1 },
                            grid: { color: '#334155' } // slate-700
                        },
                        x: {
                            grid: { display: false }
                        }
                    },
                    plugins: {
                        legend: { display: false }
                    }
                }
            });
        });
    </script>
@endif

@endsection

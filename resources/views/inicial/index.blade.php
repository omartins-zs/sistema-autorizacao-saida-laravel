@extends('layouts.app')

@section('content')
<div class="space-y-6 animate-[fadeIn_0.5s_ease-out]">
    <!-- Header da Página -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black tracking-tight text-slate-900 dark:text-white flex items-center gap-3">
                <span class="w-2.5 h-8 bg-violet-600 rounded-full block"></span>
                Fluxo de Saídas
            </h1>
            <p class="text-sm font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider mt-1">Acompanhamento de saídas de colaboradores em tempo real</p>
        </div>
        <div>
            <button onclick="openModal('modal_controle_saida')" class="px-5 py-3 bg-violet-600 hover:bg-violet-700 text-white font-bold rounded-2xl text-sm transition-all duration-300 hover:shadow-lg hover:shadow-violet-500/20 active:scale-95 flex items-center gap-2">
                <i class="fa-solid fa-plus-circle"></i> Cadastrar uma Saída
            </button>
        </div>
    </div>

    <!-- Indicadores Rápidos -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="bg-white dark:bg-slate-900 p-6 rounded-3xl border border-slate-200/60 dark:border-slate-800 shadow-sm hover:shadow-md hover:border-violet-500/30 transition-all duration-300 flex items-center justify-between group">
            <div>
                <span class="text-[10px] text-slate-400 dark:text-slate-500 font-bold uppercase tracking-widest block">Saídas Ativas / Andamento</span>
                <span class="text-4xl font-black text-slate-900 dark:text-white block mt-1 transition-all group-hover:text-violet-600 dark:group-hover:text-violet-400">{{ $saidas->count() }}</span>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-amber-500/10 text-amber-500 flex items-center justify-center transition-all duration-300 group-hover:scale-110">
                <i class="fa-solid fa-hourglass-half text-2xl"></i>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-900 p-6 rounded-3xl border border-slate-200/60 dark:border-slate-800 shadow-sm hover:shadow-md hover:border-violet-500/30 transition-all duration-300 flex items-center justify-between group">
            <div>
                <span class="text-[10px] text-slate-400 dark:text-slate-500 font-bold uppercase tracking-widest block">Particular</span>
                <span class="text-4xl font-black text-slate-900 dark:text-white block mt-1 transition-all group-hover:text-violet-600 dark:group-hover:text-violet-400">{{ $saidas->where('tipo_saida', 0)->count() }}</span>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-blue-500/10 text-blue-500 flex items-center justify-center transition-all duration-300 group-hover:scale-110">
                <i class="fa-solid fa-user-lock text-2xl"></i>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-900 p-6 rounded-3xl border border-slate-200/60 dark:border-slate-800 shadow-sm hover:shadow-md hover:border-violet-500/30 transition-all duration-300 flex items-center justify-between group">
            <div>
                <span class="text-[10px] text-slate-400 dark:text-slate-500 font-bold uppercase tracking-widest block">A Serviço</span>
                <span class="text-4xl font-black text-slate-900 dark:text-white block mt-1 transition-all group-hover:text-violet-600 dark:group-hover:text-violet-400">{{ $saidas->where('tipo_saida', 1)->count() }}</span>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-emerald-500/10 text-emerald-500 flex items-center justify-center transition-all duration-300 group-hover:scale-110">
                <i class="fa-solid fa-briefcase text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Tabela de Saídas -->
    <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/60 dark:border-slate-800 shadow-sm overflow-hidden transition-all duration-300">
        <div class="p-6 border-b border-slate-200/60 dark:border-slate-800 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
            <h3 class="text-lg font-black text-slate-900 dark:text-white flex items-center gap-2">
                <i class="fa-solid fa-list-check text-violet-600"></i> Lista de Saídas Ativas
            </h3>
            <div class="flex items-center gap-3 text-xs font-bold text-slate-400 dark:text-slate-500">
                <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-violet-600"></span> Autorizado</span>
                <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-amber-500"></span> Em Saída</span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 dark:bg-slate-950 border-b border-slate-200/60 dark:border-slate-800">
                        <th class="p-4 text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">Colaborador</th>
                        <th class="p-4 text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">Tipo</th>
                        <th class="p-4 text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">Retorno</th>
                        <th class="p-4 text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">Horário Saída</th>
                        <th class="p-4 text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 text-center">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/40">
                    @forelse($saidas as $colab)
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-850/20 transition-all duration-200">
                            <td class="p-4">
                                <div class="font-bold text-slate-900 dark:text-white transition-all hover:text-violet-600">{{ $colab->nome }}</div>
                                <div class="text-xs text-slate-400 dark:text-slate-500 font-bold uppercase tracking-wider mt-0.5">RE: {{ $colab->re }} @if($colab->departamento) | {{ $colab->departamento->descricao }} @endif</div>
                            </td>
                            <td class="p-4">
                                <span class="px-2.5 py-1 text-xs font-bold rounded-lg {{ $colab->tipo_saida == 1 ? 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-455' : 'bg-blue-500/10 text-blue-600 dark:text-blue-455' }}">
                                    {{ $colab->tipo_saida == 1 ? 'A serviço' : 'Particular' }}
                                </span>
                            </td>
                            <td class="p-4 text-sm font-semibold">
                                <span class="flex items-center gap-1.5 {{ $colab->saida_retorno == 1 ? 'text-violet-600 dark:text-violet-400 font-bold' : 'text-slate-400 dark:text-slate-600' }}">
                                    <i class="fa-solid {{ $colab->saida_retorno == 1 ? 'fa-square-check' : 'fa-square' }} text-base"></i>
                                    {{ $colab->saida_retorno == 1 ? 'Com Retorno' : 'Sem Retorno' }}
                                </span>
                            </td>
                            <td class="p-4">
                                @if($colab->hora_saida)
                                    <span class="text-sm font-bold text-amber-500 dark:text-amber-400 flex items-center gap-2">
                                        <span class="relative flex h-2 w-2">
                                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                                            <span class="relative inline-flex rounded-full h-2 w-2 bg-amber-500"></span>
                                        </span>
                                        {{ $colab->hora_saida->format('d/m H:i') }}
                                    </span>
                                @else
                                    <span class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest flex items-center gap-1.5">
                                        <i class="fa-solid fa-spinner animate-spin"></i> Aguardando Liberação
                                    </span>
                                @endif
                            </td>
                            <td class="p-4">
                                <div class="flex items-center justify-center gap-2.5">
                                    @if(auth()->user()->isPortaria())
                                        @if(!$colab->hora_saida)
                                            <!-- Liberar Saída física -->
                                            <form action="{{ route('saidas.status', $colab->id_controle_saida) }}" method="POST" class="inline">
                                                @csrf
                                                <input type="hidden" name="acao" value="liberar_saida">
                                                <button type="submit" class="p-2.5 bg-violet-600 hover:bg-violet-700 text-white rounded-xl shadow transition-all duration-200 hover:-translate-y-0.5 active:translate-y-0" title="Liberar Saída">
                                                    <i class="fa-solid fa-check text-sm w-4 h-4 flex items-center justify-center"></i>
                                                </button>
                                            </form>
                                        @elseif($colab->saida_retorno == 1)
                                            <!-- Confirmar Retorno -->
                                            <form action="{{ route('saidas.status', $colab->id_controle_saida) }}" method="POST" class="inline">
                                                @csrf
                                                <input type="hidden" name="acao" value="confirmar_retorno">
                                                <button type="submit" class="p-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl shadow transition-all duration-200 hover:-translate-y-0.5 active:translate-y-0" title="Confirmar Retorno">
                                                    <i class="fa-solid fa-arrow-rotate-left text-sm w-4 h-4 flex items-center justify-center"></i>
                                                </button>
                                            </form>
                                        @endif
                                    @endif

                                    <!-- Ver Detalhes / Edição -->
                                    <button onclick="carregaDetalhesSaida({{ $colab->id_controle_saida }})" class="p-2.5 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 rounded-xl transition-all duration-200" title="Ver Detalhes">
                                        <i class="fa-solid fa-pen-to-square text-sm w-4 h-4 flex items-center justify-center"></i>
                                    </button>

                                    <!-- Ver Assinaturas -->
                                    <button onclick="carregaAssinaturas({{ $colab->id_controle_saida }})" class="p-2.5 bg-sky-500/10 hover:bg-sky-500/20 text-sky-600 dark:text-sky-400 rounded-xl transition-all duration-200" title="Ver Assinaturas">
                                        <i class="fa-solid fa-signature text-sm w-4 h-4 flex items-center justify-center"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-12 text-center text-slate-400 dark:text-slate-500 font-semibold">
                                <i class="fa-solid fa-folder-open text-3xl opacity-20 block mb-3"></i>
                                Nenhuma saída ativa ou em andamento no momento.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modals -->
@include('inicial.partials.modal-nova-saida')
@include('inicial.partials.modal-editar-saida')
@include('inicial.partials.modal-assinaturas')

@endsection

@section('scripts')
<script>
    // Gerenciador de Modais
    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
        document.getElementById(id).classList.add('flex');
    }

    function closeModal(id) {
        document.getElementById(id).classList.remove('flex');
        document.getElementById(id).classList.add('hidden');
    }

    // Carregar informações para o Modal de Edição/Retorno
    function carregaDetalhesSaida(id) {
        $.ajax({
            url: "/saidas/" + id,
            type: "GET",
            dataType: "JSON",
            success: function(data) {
                $('#edit_id_controle_saida').val(data.id_controle_saida);
                $('#edit_re').val(data.re);
                $('#edit_nome').val(data.nome);
                $('#edit_re_autorizador').val(data.re_autorizador);
                $('#edit_nome_autorizador').val(data.nome_autorizador);
                $('#edit_tipo_saida').val(data.tipo_saida);
                $('#edit_saida_retorno').val(data.saida_retorno);
                $('#edit_obs').val(data.obs);
                $('#edit_hora_saida').val(data.hora_saida);

                // Configura ação de atualizar status no form do modal
                $('#form_edita_status').attr('action', '/saidas/' + data.id_controle_saida + '/status');

                // Mostra/oculta botões baseado no status/permissão do usuário
                if (data.hora_saida === null) {
                    $('#btn_modal_liberar').show();
                    $('#btn_modal_confirmar').hide();
                } else {
                    $('#btn_modal_liberar').hide();
                    if (data.saida_retorno == 1) {
                        $('#btn_modal_confirmar').show();
                    } else {
                        $('#btn_modal_confirmar').hide();
                    }
                }

                openModal('modal_edita_controle_saida');
            },
            error: function() {
                Swal.fire('Erro!', 'Não foi possível buscar as informações.', 'error');
            }
        });
    }

    // Carregar e exibir as Assinaturas de uma saída
    function carregaAssinaturas(id) {
        $.ajax({
            url: "/saidas/" + id + "/assinaturas",
            type: "GET",
            dataType: "JSON",
            success: function(data) {
                var tbody = $('#tabela_assinatura_body');
                tbody.empty();

                $.each(data, function(index, item) {
                    var row = $('<tr class="border-b border-slate-100 dark:border-slate-800 hover:bg-slate-50/50 dark:hover:bg-slate-900/50 transition-colors duration-250">');
                    row.append($('<td class="p-3 text-sm font-bold text-violet-600 dark:text-violet-400">').text(item.status_descricao));
                    row.append($('<td class="p-3 text-sm font-semibold text-slate-500 dark:text-slate-400">').text(item.re));
                    row.append($('<td class="p-3 text-sm font-semibold text-slate-800 dark:text-slate-200">').text(item.nome));
                    row.append($('<td class="p-3 text-sm text-slate-400 dark:text-slate-500">').text(item.data));
                    tbody.append(row);
                });

                openModal('modal_saida_assinatura');
            },
            error: function() {
                Swal.fire('Erro!', 'Não foi possível buscar as assinaturas.', 'error');
            }
        });
    }

    // Auto-Refresh Polling para Portaria
    let ultimaAtualizacao = "{{ $ultimaAtualizacao }}";
    const audioAlerta = new Audio('data:audio/mp3;base64,//NExAAAAANIAAAAAExBTUUzLjEwMKqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqq'); 
    // Em produção, você substituiria o base64 longo acima por: new Audio('/sounds/alert.mp3');
    // Para simplificar, vou usar um bip feito na Web Audio API em vez de um arquivo MP3.

    const tocarBip = () => {
        try {
            const actx = new (window.AudioContext || window.webkitAudioContext)();
            const osc = actx.createOscillator();
            const gain = actx.createGain();
            osc.connect(gain);
            gain.connect(actx.destination);
            osc.type = 'sine';
            osc.frequency.setValueAtTime(880, actx.currentTime); // Nota A5
            gain.gain.setValueAtTime(0.1, actx.currentTime);
            osc.start();
            gain.gain.exponentialRampToValueAtTime(0.00001, actx.currentTime + 0.5);
            osc.stop(actx.currentTime + 0.5);
        } catch(e) {}
    };

    setInterval(function() {
        // Apenas recarrega se o modal não estiver aberto (para não atrapalhar quem está editando)
        if ($('#modal_saida_nova').hasClass('hidden') && $('#modal_saida_editar').hasClass('hidden')) {
            $.ajax({
                url: "{{ route('inicial.ultima-atualizacao') }}",
                type: "GET",
                dataType: "JSON",
                success: function(data) {
                    if (data.ultima_atualizacao && data.ultima_atualizacao > ultimaAtualizacao) {
                        tocarBip();
                        // Espera meio segundo para o bip tocar e recarrega
                        setTimeout(() => {
                            window.location.reload();
                        }, 500);
                    }
                }
            });
        }
    }, 15000); // 15 segundos
</script>
@endsection

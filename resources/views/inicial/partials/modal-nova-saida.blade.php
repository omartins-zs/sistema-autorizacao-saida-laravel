<!-- Modal Cadastro Saída -->
<div id="modal_controle_saida" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm transition-all duration-300">
    <div class="bg-white dark:bg-slate-900 w-full max-w-2xl rounded-3xl border border-slate-200 dark:border-slate-800 shadow-2xl overflow-hidden transform scale-100 transition-all duration-300">
        <!-- Header -->
        <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex justify-between items-center bg-slate-50 dark:bg-slate-900/50">
            <h3 class="text-lg font-black text-slate-900 dark:text-white flex items-center gap-2">
                <i class="fa-solid fa-plus-circle text-violet-600"></i> Adicionar Nova Saída
            </h3>
            <button onclick="closeModal('modal_controle_saida')" class="w-8 h-8 rounded-xl bg-slate-200/50 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 flex items-center justify-center transition-all">
                <i class="fa-solid fa-xmark text-slate-500 dark:text-slate-400"></i>
            </button>
        </div>

        <!-- Form -->
        <form action="{{ route('saidas.store') }}" method="POST" class="p-6 space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Autorizado Por -->
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-2">RE Autorizador</label>
                    <input 
                        type="text" 
                        id="re_autorizador" 
                        name="re_autorizador" 
                        value="{{ auth()->user()->isPortaria() ? '' : auth()->user()->re }}"
                        {{ auth()->user()->isPortaria() ? '' : 'readonly' }}
                        required 
                        class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-violet-500 focus:border-violet-500 text-sm text-slate-700 dark:text-slate-200 transition-all outline-none"
                    />
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-2">Nome Autorizador</label>
                    <input 
                        type="text" 
                        id="nome_autorizador" 
                        value="{{ auth()->user()->isPortaria() ? '' : auth()->user()->name }}"
                        readonly
                        required 
                        class="w-full px-4 py-3 bg-slate-100 dark:bg-slate-850 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-500 dark:text-slate-400 outline-none cursor-not-allowed"
                    />
                </div>

                <!-- Colaborador que vai Sair -->
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-2">Busque o Colaborador (Digite RE ou Nome)</label>
                    <input 
                        type="text" 
                        id="busca_colaborador" 
                        placeholder="Ex: 1001"
                        required 
                        class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-violet-500 focus:border-violet-500 text-sm text-slate-700 dark:text-slate-200 transition-all outline-none"
                    />
                    <input type="hidden" id="colaborador_re" name="re" />
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-2">Nome Colaborador</label>
                    <input 
                        type="text" 
                        id="colaborador_nome" 
                        readonly 
                        required 
                        class="w-full px-4 py-3 bg-slate-100 dark:bg-slate-850 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-500 dark:text-slate-400 outline-none cursor-not-allowed"
                    />
                </div>

                <!-- Configurações de Saída -->
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-2">Tipo de Saída</label>
                    <select name="tipo_saida" required class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-violet-500 focus:border-violet-500 text-sm text-slate-700 dark:text-slate-200 transition-all outline-none">
                        <option value="">Selecione</option>
                        <option value="0">Particular</option>
                        <option value="1">A Serviço</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-2">Retorna no mesmo dia?</label>
                    <select name="saida_retorno" required class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-violet-500 focus:border-violet-500 text-sm text-slate-700 dark:text-slate-200 transition-all outline-none">
                        <option value="">Selecione</option>
                        <option value="0">Sem Retorno (Direto p/ Casa)</option>
                        <option value="1">Com Retorno</option>
                    </select>
                </div>

                <div class="col-span-1 md:col-span-2">
                    <label class="block text-xs font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-2">Observações / Motivo</label>
                    <textarea 
                        name="obs" 
                        rows="3" 
                        placeholder="Descreva brevemente o motivo da saída..."
                        class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-violet-500 focus:border-violet-500 text-sm text-slate-700 dark:text-slate-200 transition-all outline-none resize-none"
                    ></textarea>
                </div>
            </div>

            <!-- Footer -->
            <div class="border-t border-slate-200 dark:border-slate-800 pt-4 flex justify-end gap-3 bg-slate-50 dark:bg-slate-900/50 -mx-6 -mb-6 p-6">
                <button type="button" onclick="closeModal('modal_controle_saida')" class="px-5 py-3 bg-slate-200 hover:bg-slate-300 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 font-bold rounded-xl text-sm transition-all">
                    Cancelar
                </button>
                <button type="submit" class="px-5 py-3 bg-violet-600 hover:bg-violet-700 text-white font-bold rounded-xl text-sm transition-all shadow-lg shadow-violet-500/10">
                    Confirmar e Assinar
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Autocomplete para o Colaborador
        $("#busca_colaborador").autocomplete({
            source: function(request, response) {
                $.ajax({
                    url: "{{ route('autocomplete.colaboradores') }}",
                    type: 'POST',
                    dataType: "json",
                    data: {
                        search: request.term,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(data) {
                        response(data);
                    }
                });
            },
            select: function(event, ui) {
                // Preenche os campos
                $('#colaborador_re').val(ui.item.re);
                $('#busca_colaborador').val(ui.item.re);
                $('#colaborador_nome').val(ui.item.value);
                return false;
            },
            focus: function(event, ui) {
                return false;
            }
        });

        @if(auth()->user()->isPortaria())
        // Autocomplete para o Autorizador (se logado como portaria/admin)
        $("#re_autorizador").autocomplete({
            source: function(request, response) {
                $.ajax({
                    url: "{{ route('autocomplete.colaboradores') }}",
                    type: 'POST',
                    dataType: "json",
                    data: {
                        search: request.term,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(data) {
                        response(data);
                    }
                });
            },
            select: function(event, ui) {
                $('#re_autorizador').val(ui.item.re);
                $('#nome_autorizador').val(ui.item.value);
                return false;
            },
            focus: function(event, ui) {
                return false;
            }
        });
        @endif
    });
</script>

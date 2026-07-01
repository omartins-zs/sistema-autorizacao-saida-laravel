<!-- Modal Editar / Liberar Saída -->
<div id="modal_edita_controle_saida" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm transition-all duration-300">
    <div class="bg-white dark:bg-slate-900 w-full max-w-2xl rounded-3xl border border-slate-200 dark:border-slate-800 shadow-2xl overflow-hidden transform scale-100 transition-all duration-300">
        <!-- Header -->
        <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex justify-between items-center bg-slate-50 dark:bg-slate-900/50">
            <h3 class="text-lg font-black text-slate-900 dark:text-white flex items-center gap-2">
                <i class="fa-solid fa-edit text-violet-600"></i> Detalhes & Retorno da Saída
            </h3>
            <button onclick="closeModal('modal_edita_controle_saida')" class="w-8 h-8 rounded-xl bg-slate-200/50 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 flex items-center justify-center transition-all">
                <i class="fa-solid fa-xmark text-slate-500 dark:text-slate-400"></i>
            </button>
        </div>

        <!-- Form -->
        <form id="form_edita_status" method="POST" class="p-6 space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <input type="hidden" name="id_controle_saida" id="edit_id_controle_saida">

                <!-- Autorizador -->
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-2">Autorizado Por</label>
                    <input 
                        type="text" 
                        id="edit_re_autorizador" 
                        readonly 
                        class="w-full px-4 py-3 bg-slate-100 dark:bg-slate-850 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-500 dark:text-slate-400 cursor-not-allowed outline-none"
                    />
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-2">Nome Autorizador</label>
                    <input 
                        type="text" 
                        id="edit_nome_autorizador" 
                        readonly 
                        class="w-full px-4 py-3 bg-slate-100 dark:bg-slate-850 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-500 dark:text-slate-400 cursor-not-allowed outline-none"
                    />
                </div>

                <!-- Colaborador -->
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-2">RE Colaborador</label>
                    <input 
                        type="text" 
                        id="edit_re" 
                        readonly 
                        class="w-full px-4 py-3 bg-slate-100 dark:bg-slate-850 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-500 dark:text-slate-400 cursor-not-allowed outline-none"
                    />
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-2">Nome Colaborador</label>
                    <input 
                        type="text" 
                        id="edit_nome" 
                        readonly 
                        class="w-full px-4 py-3 bg-slate-100 dark:bg-slate-850 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-500 dark:text-slate-400 cursor-not-allowed outline-none"
                    />
                </div>

                <!-- Configs -->
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-2">Tipo de Saída</label>
                    <select id="edit_tipo_saida" disabled class="w-full px-4 py-3 bg-slate-100 dark:bg-slate-850 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-500 dark:text-slate-400 cursor-not-allowed outline-none">
                        <option value="0">Particular</option>
                        <option value="1">A Serviço</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-2">Retorno</label>
                    <select id="edit_saida_retorno" disabled class="w-full px-4 py-3 bg-slate-100 dark:bg-slate-850 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-500 dark:text-slate-400 cursor-not-allowed outline-none">
                        <option value="0">Sem Retorno</option>
                        <option value="1">Com Retorno</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-2">Horário da Saída</label>
                    <input 
                        type="datetime-local" 
                        id="edit_hora_saida" 
                        readonly 
                        class="w-full px-4 py-3 bg-slate-100 dark:bg-slate-850 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-500 dark:text-slate-400 cursor-not-allowed outline-none"
                    />
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-2">Observações</label>
                    <textarea 
                        id="edit_obs" 
                        readonly 
                        rows="2"
                        class="w-full px-4 py-3 bg-slate-100 dark:bg-slate-850 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-500 dark:text-slate-400 cursor-not-allowed outline-none resize-none"
                    ></textarea>
                </div>
            </div>

            <!-- Footer -->
            <div class="border-t border-slate-200 dark:border-slate-800 pt-4 flex justify-end gap-3 bg-slate-50 dark:bg-slate-900/50 -mx-6 -mb-6 p-6">
                <button type="button" onclick="closeModal('modal_edita_controle_saida')" class="px-5 py-3 bg-slate-200 hover:bg-slate-300 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 font-bold rounded-xl text-sm transition-all">
                    Fechar
                </button>

                @if(auth()->user()->isPortaria())
                    <!-- Botões de ação baseados no status carregado via AJAX -->
                    <button type="submit" id="btn_modal_liberar" name="acao" value="liberar_saida" class="px-5 py-3 bg-violet-600 hover:bg-violet-700 text-white font-bold rounded-xl text-sm transition-all shadow-lg shadow-violet-500/10">
                        <i class="fa-solid fa-check mr-1"></i> Liberar Saída
                    </button>
                    <button type="submit" id="btn_modal_confirmar" name="acao" value="confirmar_retorno" class="px-5 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-sm transition-all shadow-lg shadow-emerald-500/10">
                        <i class="fa-solid fa-arrow-rotate-left mr-1"></i> Confirmar Retorno
                    </button>
                @endif
            </div>
        </form>
    </div>
</div>

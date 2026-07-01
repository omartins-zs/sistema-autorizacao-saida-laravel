<!-- Modal Assinaturas -->
<div id="modal_saida_assinatura" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm transition-all duration-300">
    <div class="bg-white dark:bg-slate-900 w-full max-w-2xl rounded-3xl border border-slate-200 dark:border-slate-800 shadow-2xl overflow-hidden transform scale-100 transition-all duration-300">
        <!-- Header -->
        <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex justify-between items-center bg-slate-50 dark:bg-slate-900/50">
            <h3 class="text-lg font-black text-slate-900 dark:text-white flex items-center gap-2">
                <i class="fa-solid fa-signature text-violet-600"></i> Assinaturas da Saída
            </h3>
            <button onclick="closeModal('modal_saida_assinatura')" class="w-8 h-8 rounded-xl bg-slate-200/50 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 flex items-center justify-center transition-all">
                <i class="fa-solid fa-xmark text-slate-500 dark:text-slate-400"></i>
            </button>
        </div>

        <!-- Table Content -->
        <div class="p-6">
            <div class="overflow-x-auto max-h-96">
                <table class="w-full text-left border-collapse" id="tabela_assinatura">
                    <thead>
                        <tr class="bg-slate-50 dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800">
                            <th class="p-3 text-xs font-bold uppercase tracking-wider text-slate-400">Status</th>
                            <th class="p-3 text-xs font-bold uppercase tracking-wider text-slate-400">RE</th>
                            <th class="p-3 text-xs font-bold uppercase tracking-wider text-slate-400">Nome</th>
                            <th class="p-3 text-xs font-bold uppercase tracking-wider text-slate-400">Horário</th>
                        </tr>
                    </thead>
                    <tbody id="tabela_assinatura_body" class="divide-y divide-slate-100 dark:divide-slate-800/50">
                        <!-- Carregado via AJAX -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Footer -->
        <div class="border-t border-slate-200 dark:border-slate-800 pt-4 flex justify-end gap-3 bg-slate-50 dark:bg-slate-900/50 p-6">
            <button type="button" onclick="closeModal('modal_saida_assinatura')" class="px-5 py-3 bg-slate-200 hover:bg-slate-300 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 font-bold rounded-xl text-sm transition-all">
                Fechar
            </button>
        </div>
    </div>
</div>

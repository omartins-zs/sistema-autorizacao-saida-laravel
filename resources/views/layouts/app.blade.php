<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $titulo ?? 'Sistema de Autorização de Saídas' }}</title>

    <!-- Google Fonts: Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                    }
                }
            }
        }

        // Script para prevenir flashing do tema
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }

        function toggleDarkMode() {
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.theme = 'light';
            } else {
                document.documentElement.classList.add('dark');
                localStorage.theme = 'dark';
            }
        }
    </script>

    <!-- FontAwesome Icons CDN -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- jQuery & jQuery UI para Autocomplete -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>

    <style>
        /* Estilização customizada do Autocomplete */
        .ui-autocomplete {
            background: #1e293b !important;
            border: 1px solid #475569 !important;
            border-radius: 0.75rem !important;
            color: #f8fafc !important;
            font-family: 'Outfit', sans-serif !important;
            padding: 0.5rem !important;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3) !important;
            z-index: 9999 !important;
        }
        .ui-menu-item-wrapper:hover, .ui-state-active {
            background-color: #7c3aed !important; /* violet-600 */
            color: #ffffff !important;
            border-radius: 0.5rem !important;
            border: none !important;
        }
        .ui-helper-hidden-accessible {
            display: none !important;
        }
    </style>
</head>
<body class="bg-slate-50 dark:bg-slate-950 text-slate-800 dark:text-slate-100 min-h-screen flex flex-col transition-colors duration-300">
    
    <!-- Navbar -->
    <nav class="bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800 shadow-sm sticky top-0 z-40 transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-xl bg-violet-600 flex items-center justify-center text-white shadow-lg shadow-violet-500/20">
                        <i class="fa-solid fa-door-open text-lg"></i>
                    </div>
                    <div>
                        <span class="text-lg font-black tracking-wider text-slate-900 dark:text-white block">AUTORIZAÇÃO SAÍDA</span>
                        <span class="text-[10px] text-slate-400 dark:text-slate-500 font-bold uppercase tracking-widest -mt-1 block">Controle Corporativo</span>
                    </div>
                </div>

                <!-- Links Centrais (Menu) -->
                <div class="hidden md:flex items-center space-x-6">
                    <a href="{{ route('inicial') }}" class="text-sm font-semibold {{ request()->is('inicial') || request()->is('/') ? 'text-violet-600 dark:text-violet-400' : 'text-slate-500 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white' }} transition-all flex items-center gap-2">
                        <i class="fa-solid fa-house-laptop"></i> Inicial
                    </a>
                    <a href="{{ route('relatorio.index') }}" class="text-sm font-semibold {{ request()->is('relatorio*') ? 'text-violet-600 dark:text-violet-400' : 'text-slate-500 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white' }} transition-all flex items-center gap-2">
                        <i class="fa-solid fa-chart-line"></i> Relatório
                    </a>
                    @if(auth()->user()->isRH())
                        <a href="{{ route('audit-logs.index') }}" class="text-sm font-semibold {{ request()->is('audit-logs*') ? 'text-violet-600 dark:text-violet-400' : 'text-slate-500 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white' }} transition-all flex items-center gap-2">
                            <i class="fa-solid fa-shield-halved"></i> Auditoria
                        </a>
                    @endif
                </div>

                <!-- Ações do Lado Direito -->
                <div class="flex items-center space-x-4">
                    <!-- Toggle Dark Mode -->
                    <button onclick="toggleDarkMode()" class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-750 transition-all flex items-center justify-center">
                        <i class="fa-solid fa-moon dark:hidden"></i>
                        <i class="fa-solid fa-sun hidden dark:block"></i>
                    </button>

                    <!-- Usuário Logado -->
                    <div class="flex items-center gap-3 pl-3 border-l border-slate-200 dark:border-slate-800">
                        <div class="hidden sm:flex flex-col text-right">
                            <span class="text-xs font-bold text-slate-900 dark:text-white leading-3">{{ auth()->user()->name }}</span>
                            <span class="text-[10px] font-semibold text-slate-400 uppercase tracking-widest mt-1">{{ auth()->user()->role }}</span>
                        </div>
                        <a href="{{ route('logout') }}" class="w-10 h-10 rounded-xl bg-rose-50 dark:bg-rose-950/20 text-rose-600 dark:text-rose-400 hover:bg-rose-100 dark:hover:bg-rose-900/30 transition-all flex items-center justify-center" title="Sair do sistema">
                            <i class="fa-solid fa-power-off text-sm"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Conteúdo Principal -->
    <main class="flex-grow max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
        @if(session('success'))
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'success',
                        title: 'Sucesso!',
                        text: "{{ session('success') }}",
                        timer: 3500,
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-end'
                    });
                });
            </script>
        @endif

        @if(session('error'))
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Atenção!',
                        text: "{{ session('error') }}",
                        timer: 3500,
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-end'
                    });
                });
            </script>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white dark:bg-slate-900 border-t border-slate-200 dark:border-slate-800 py-4 transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 text-center text-xs text-slate-400 dark:text-slate-500 font-semibold tracking-wider uppercase">
            &copy; {{ date('Y') }} — Autorização de Saídas S/A. Todos os direitos reservados.
        </div>
    </footer>

    @yield('scripts')
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Admin') - RYPER_HUB</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-zinc-950 text-zinc-100 font-sans antialiased min-h-dvh">

    {{-- Backdrop mobile drawer --}}
    <div id="sidebar-backdrop" class="fixed inset-0 z-30 bg-black/60 hidden lg:hidden" aria-hidden="true"></div>

    {{-- Sidebar navigasi admin --}}
    <aside id="admin-sidebar" aria-label="Navigasi admin"
        class="fixed inset-y-0 left-0 z-40 w-64 bg-zinc-900 border-r border-zinc-800 flex flex-col justify-between -translate-x-full lg:translate-x-0 transition-transform duration-200">
        <div class="p-5">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <a href="{{ route('hubs.index') }}" class="text-xl font-bold tracking-wider text-white block">
                        RYPER<span class="text-emerald-500">_</span>HUB
                    </a>
                    <p class="text-xs text-zinc-500 mt-0.5">Panel admin</p>
                </div>
                <button id="sidebar-close-btn" type="button" aria-label="Tutup menu navigasi"
                    class="lg:hidden min-h-11 min-w-11 rounded-lg text-zinc-400 hover:text-white hover:bg-zinc-800 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <nav class="space-y-1.5" aria-label="Menu utama">
                @php
                    $isDashboard = request()->routeIs('hubs.*') || request()->routeIs('transactions.create');
                    $isBookings = request()->routeIs('transactions.booking');
                    $isReports = request()->routeIs('reports.*');
                @endphp

                <a href="{{ route('hubs.index') }}"
                    @if($isDashboard) aria-current="page" @endif
                    class="w-full justify-start gap-3 px-3.5 py-2.5 rounded-lg text-sm font-medium transition-colors border-l-2 {{ $isDashboard ? 'bg-zinc-800/80 text-white border-emerald-500' : 'border-transparent text-zinc-400 hover:text-zinc-100 hover:bg-zinc-800/50' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('transactions.booking') }}"
                    @if($isBookings) aria-current="page" @endif
                    class="w-full justify-start gap-3 px-3.5 py-2.5 rounded-lg text-sm font-medium transition-colors border-l-2 {{ $isBookings ? 'bg-zinc-800/80 text-white border-emerald-500' : 'border-transparent text-zinc-400 hover:text-zinc-100 hover:bg-zinc-800/50' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span>Daftar reservasi</span>
                </a>

                <a href="{{ route('reports.index') }}"
                    @if($isReports) aria-current="page" @endif
                    class="w-full justify-start gap-3 px-3.5 py-2.5 rounded-lg text-sm font-medium transition-colors border-l-2 {{ $isReports ? 'bg-zinc-800/80 text-white border-emerald-500' : 'border-transparent text-zinc-400 hover:text-zinc-100 hover:bg-zinc-800/50' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    <span>Laporan keuangan</span>
                </a>
            </nav>
        </div>

        <div class="p-5 border-t border-zinc-800 space-y-3">
            @auth
                <div class="text-xs text-zinc-500">
                    Masuk sebagai <span class="text-zinc-200 font-medium block truncate">{{ Auth::user()->name }}</span>
                </div>
            @endauth
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full min-h-11 px-4 py-2.5 rounded-lg text-sm font-medium text-zinc-400 hover:text-rose-400 hover:bg-zinc-800/70 border border-zinc-800 transition-colors">
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- Area konten utama --}}
    <div class="lg:pl-64 min-h-dvh flex flex-col">
        <header class="sticky top-0 z-20 bg-zinc-950/90 backdrop-blur-sm border-b border-zinc-800/80 px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <button id="sidebar-open-btn" type="button" aria-label="Buka menu navigasi"
                    aria-expanded="false" aria-controls="admin-sidebar"
                    class="lg:hidden min-h-11 min-w-11 rounded-lg bg-zinc-900 border border-zinc-800 text-zinc-300 hover:text-white hover:border-zinc-700 transition-colors shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <span class="text-sm font-semibold text-zinc-200 truncate">@yield('page_title', 'Dashboard')</span>
            </div>

            <a href="{{ route('home') }}" class="text-xs font-medium text-zinc-400 hover:text-emerald-400 transition-colors shrink-0 px-2 py-2">
                Halaman utama
            </a>
        </header>

        <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8 max-w-7xl w-full mx-auto">
            @yield('content')
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            const openBtn = document.getElementById('sidebar-open-btn');
            const closeBtn = document.getElementById('sidebar-close-btn');

            function openSidebar() {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
                openBtn?.setAttribute('aria-expanded', 'true');
            }

            function closeSidebar() {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
                openBtn?.setAttribute('aria-expanded', 'false');
            }

            openBtn?.addEventListener('click', openSidebar);
            closeBtn?.addEventListener('click', closeSidebar);
            backdrop?.addEventListener('click', closeSidebar);

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && !sidebar.classList.contains('-translate-x-full')) {
                    closeSidebar();
                }
            });
        });
    </script>
    @stack('scripts')
</body>
</html>

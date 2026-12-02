<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RYPER_HUB | Gaming Lounge</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-zinc-950 text-zinc-100 font-sans antialiased selection:bg-emerald-500 selection:text-white min-h-dvh flex flex-col">

    <nav class="sticky top-0 w-full z-40 border-b border-zinc-800/80 bg-zinc-950/90 backdrop-blur-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-3.5 flex flex-wrap justify-between items-center gap-3">
            <a href="{{ route('home') }}" class="text-xl sm:text-2xl font-bold tracking-wider uppercase text-white">
                RYPER<span class="text-emerald-500">_</span>HUB
            </a>
            <div class="flex items-center gap-2 sm:gap-4">
                <a href="#rooms" class="hidden sm:inline-flex items-center justify-center px-3 py-2 text-xs font-bold uppercase tracking-wider text-zinc-400 hover:text-emerald-400 transition-colors">
                    RUANGAN
                </a>
                @auth
                    <a href="{{ Auth::user()->isAdmin() ? route('hubs.index') : route('customer.dashboard') }}"
                        class="inline-flex items-center justify-center text-center min-h-11 px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold uppercase tracking-wider transition-colors">
                        {{ Auth::user()->isAdmin() ? 'PANEL ADMIN' : 'DASHBOARD SAYA' }}
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center text-center min-h-11 px-3 py-2 text-xs font-bold uppercase tracking-wider text-zinc-300 hover:text-emerald-400 transition-colors">
                        MASUK
                    </a>
                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center text-center min-h-11 px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold uppercase tracking-wider transition-colors">
                        BOOKING
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="flex-1">
        <header class="py-16 sm:py-24 lg:py-32 border-b border-zinc-900">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 text-center">
                <p class="text-xs font-bold uppercase tracking-widest text-emerald-400 mb-4">
                    SISTEM BOOKING ONLINE TELAH DIBUKA
                </p>
                <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black uppercase tracking-tight text-white mb-6 leading-tight">
                    ELEVATE YOUR <br><span class="text-emerald-400">GAMING EXPERIENCE</span>
                </h1>
                <p class="text-zinc-400 text-base sm:text-lg max-w-2xl mx-auto mb-8 leading-relaxed">
                    Premium gaming lounge di Bandar Lampung. Rasakan performa rata kanan dan kenyamanan tanpa batas. Booking tempatmu sebelum kehabisan.
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                    <a href="#rooms" class="inline-flex items-center justify-center text-center w-full sm:w-auto min-h-11 px-7 py-3 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-bold uppercase tracking-wider transition-colors">
                        LIHAT RUANGAN
                    </a>
                    @guest
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center text-center w-full sm:w-auto min-h-11 px-7 py-3 rounded-lg bg-zinc-900 hover:bg-zinc-800 border border-zinc-800 hover:border-zinc-700 text-zinc-200 hover:text-white text-sm font-bold uppercase tracking-wider transition-colors">
                            MASUK KE AKUN
                        </a>
                    @endguest
                </div>
            </div>
        </header>

        <section class="py-12 border-b border-zinc-900 bg-zinc-900/30">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 text-center">
                <p class="text-xs font-bold text-zinc-500 uppercase tracking-widest mb-6">GAME POPULER TERSEDIA</p>
                <div class="flex flex-wrap justify-center gap-x-8 sm:gap-x-12 gap-y-4 text-lg sm:text-xl font-black tracking-wider uppercase text-zinc-400">
                    <span class="hover:text-emerald-400 transition-colors">GTA V</span>
                    <span class="hover:text-emerald-400 transition-colors">GTA VI</span>
                    <span class="hover:text-emerald-400 transition-colors">EA FC 26</span>
                    <span class="hover:text-emerald-400 transition-colors">TEKKEN 8</span>
                    <span class="hover:text-emerald-400 transition-colors">MINECRAFT</span>
                </div>
            </div>
        </section>

        <section id="rooms" class="py-16 sm:py-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6">
                <div class="mb-10 sm:mb-12">
                    <h2 class="text-2xl sm:text-3xl font-black uppercase tracking-wide text-white mb-2">KATALOG RUANGAN</h2>
                    <p class="text-zinc-400 text-sm sm:text-base">Pilih tier ruangan sesuai fasilitas dan kebutuhan mabar kamu.</p>
                </div>

                @php
                    $ctaRoute = Auth::check()
                        ? (Auth::user()->isAdmin() ? route('hubs.index') : route('customer.dashboard'))
                        : route('login');
                    $ctaLabel = Auth::check() ? 'BUKA DASHBOARD' : 'LOGIN UNTUK BOOKING';
                @endphp

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <article class="bg-zinc-900/60 border border-zinc-800 hover:border-zinc-700 rounded-xl p-6 sm:p-8 flex flex-col transition-colors">
                        <p class="text-emerald-400 text-xs font-bold uppercase tracking-wider mb-2">STANDARD TIER</p>
                        <h3 class="text-2xl font-black uppercase text-white mb-2">HUB_STD</h3>
                        <p class="text-zinc-400 text-sm mb-6 pb-6 border-b border-zinc-800">
                            Ruangan nyaman untuk solo player atau duo dengan performa stabil untuk game kompetitif.
                        </p>
                        <div class="mb-6 tabular-nums">
                            <span class="text-3xl font-black text-white">Rp 15.000</span>
                            <span class="text-zinc-500 text-sm">/jam</span>
                        </div>
                        <ul class="space-y-2.5 text-sm text-zinc-300 mb-8 flex-1">
                            <li>PC RTX 3060 / PS5</li>
                            <li>Monitor 144Hz</li>
                            <li>Sofa standar</li>
                        </ul>
                        <a href="{{ $ctaRoute }}" class="inline-flex items-center justify-center text-center w-full min-h-11 px-4 py-2.5 rounded-lg bg-zinc-800 hover:bg-zinc-700 border border-zinc-700 hover:border-zinc-600 text-zinc-100 text-xs font-bold uppercase tracking-wider transition-colors">
                            {{ $ctaLabel }}
                        </a>
                    </article>

                    <article class="bg-zinc-900 border border-zinc-600 hover:border-zinc-500 rounded-xl p-6 sm:p-8 flex flex-col transition-colors">
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <p class="text-emerald-400 text-xs font-bold uppercase tracking-wider">VIP TIER</p>
                            <span class="text-xs font-semibold uppercase tracking-wider text-zinc-400">PILIHAN FAVORIT</span>
                        </div>
                        <h3 class="text-2xl font-black uppercase text-white mb-2">HUB_VIP</h3>
                        <p class="text-zinc-400 text-sm mb-6 pb-6 border-b border-zinc-800">
                            Privasi ekstra untuk squad hingga 5 orang. Ruangan kedap suara dengan setup lebih lega.
                        </p>
                        <div class="mb-6 tabular-nums">
                            <span class="text-3xl font-black text-white">Rp 25.000</span>
                            <span class="text-zinc-500 text-sm">/jam</span>
                        </div>
                        <ul class="space-y-2.5 text-sm text-zinc-300 mb-8 flex-1">
                            <li>PC RTX 4060 / PS5</li>
                            <li>Monitor 240Hz</li>
                            <li>AC dan air purifier dedicated</li>
                        </ul>
                        <a href="{{ $ctaRoute }}" class="inline-flex items-center justify-center text-center w-full min-h-11 px-4 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold uppercase tracking-wider transition-colors">
                            {{ $ctaLabel }}
                        </a>
                    </article>

                    <article class="bg-zinc-900/60 border border-zinc-800 hover:border-zinc-700 rounded-xl p-6 sm:p-8 flex flex-col transition-colors">
                        <p class="text-emerald-400 text-xs font-bold uppercase tracking-wider mb-2">VVIP TIER</p>
                        <h3 class="text-2xl font-black uppercase text-white mb-2">HUB_VVIP</h3>
                        <p class="text-zinc-400 text-sm mb-6 pb-6 border-b border-zinc-800">
                            Pengalaman maksimal dengan home theater setup, VR Gear, serta fasilitas hiburan lengkap.
                        </p>
                        <div class="mb-6 tabular-nums">
                            <span class="text-3xl font-black text-white">Rp 40.000</span>
                            <span class="text-zinc-500 text-sm">/jam</span>
                        </div>
                        <ul class="space-y-2.5 text-sm text-zinc-300 mb-8 flex-1">
                            <li>Konsol lengkap + VR Gear</li>
                            <li>TV OLED 65" + surround sound</li>
                            <li>Recliner sofa premium</li>
                        </ul>
                        <a href="{{ $ctaRoute }}" class="inline-flex items-center justify-center text-center w-full min-h-11 px-4 py-2.5 rounded-lg bg-zinc-800 hover:bg-zinc-700 border border-zinc-700 hover:border-zinc-600 text-zinc-100 text-xs font-bold uppercase tracking-wider transition-colors">
                            {{ $ctaLabel }}
                        </a>
                    </article>
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t border-zinc-900 py-8 text-center text-zinc-500 text-xs uppercase tracking-wider px-4">
        <p>&copy; {{ date('Y') }} RYPER_HUB CONSOLE. ALL RIGHTS RESERVED.</p>
    </footer>

</body>
</html>

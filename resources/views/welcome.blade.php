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
            <a href="{{ route('home') }}" class="text-xl sm:text-2xl font-bold tracking-wider text-white">
                RYPER<span class="text-emerald-500">_</span>HUB
            </a>
            <div class="flex items-center gap-2 sm:gap-4">
                <a href="#rooms" class="hidden sm:inline-flex px-3 py-2 text-sm font-medium text-zinc-400 hover:text-zinc-100 transition-colors">
                    Katalog ruangan
                </a>
                @auth
                    <a href="{{ Auth::user()->isAdmin() ? route('hubs.index') : route('customer.dashboard') }}"
                        class="min-h-11 px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-semibold transition-colors">
                        {{ Auth::user()->isAdmin() ? 'Panel admin' : 'Dashboard saya' }}
                    </a>
                @else
                    <a href="{{ route('login') }}" class="min-h-11 px-3 py-2 text-sm font-medium text-zinc-300 hover:text-white transition-colors">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="min-h-11 px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-semibold transition-colors">
                        Daftar & booking
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="flex-1">
        <header class="py-16 sm:py-24 lg:py-32 border-b border-zinc-900">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 text-center">
                <p class="text-xs font-semibold uppercase tracking-widest text-emerald-400 mb-4">
                    Reservasi online Bandar Lampung
                </p>
                <h1 class="text-3xl sm:text-5xl lg:text-6xl font-bold tracking-tight text-white mb-6 leading-tight">
                    Gaming lounge nyaman dengan <span class="text-emerald-400">performa maksimal</span>
                </h1>
                <p class="text-zinc-400 text-base sm:text-lg max-w-2xl mx-auto mb-8 leading-relaxed">
                    Pilih ruangan Standard, VIP, atau VVIP sesuai kebutuhan mabar kamu. Cek ketersediaan dan jadwalkan waktu bermain langsung secara online.
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                    <a href="#rooms" class="w-full sm:w-auto min-h-11 px-6 py-3 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-semibold transition-colors">
                        Lihat pilihan ruangan
                    </a>
                    @guest
                        <a href="{{ route('login') }}" class="w-full sm:w-auto min-h-11 px-6 py-3 rounded-lg bg-zinc-900 hover:bg-zinc-800 border border-zinc-800 text-zinc-200 text-sm font-semibold transition-colors">
                            Masuk ke akun
                        </a>
                    @endguest
                </div>
            </div>
        </header>

        <section class="py-12 border-b border-zinc-900 bg-zinc-900/30">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 text-center">
                <p class="text-xs font-medium text-zinc-500 uppercase tracking-widest mb-6">Game populer tersedia</p>
                <div class="flex flex-wrap justify-center gap-x-10 gap-y-4 text-lg sm:text-xl font-bold tracking-wider text-zinc-400">
                    <span>GTA V</span>
                    <span>MINECRAFT</span>
                    <span>ROBLOX</span>
                </div>
            </div>
        </section>

        <section id="rooms" class="py-16 sm:py-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6">
                <div class="mb-10 sm:mb-12">
                    <h2 class="text-2xl sm:text-3xl font-bold text-white mb-2">Katalog ruangan</h2>
                    <p class="text-zinc-400 text-sm sm:text-base">Pilih tier ruangan sesuai fasilitas dan jumlah pemain.</p>
                </div>

                @php
                    $ctaRoute = Auth::check()
                        ? (Auth::user()->isAdmin() ? route('hubs.index') : route('customer.dashboard'))
                        : route('login');
                    $ctaLabel = Auth::check() ? 'Buka dashboard' : 'Login untuk booking';
                @endphp

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <article class="bg-zinc-900 border border-zinc-800 rounded-xl p-6 sm:p-8 flex flex-col">
                        <p class="text-emerald-400 text-xs font-semibold uppercase tracking-wider mb-2">Standard tier</p>
                        <h3 class="text-2xl font-bold text-white mb-2">HUB_STD</h3>
                        <p class="text-zinc-400 text-sm mb-6 pb-6 border-b border-zinc-800">
                            Ruangan nyaman untuk solo player atau duo dengan performa stabil untuk game kompetitif.
                        </p>
                        <div class="mb-6 tabular-nums">
                            <span class="text-3xl font-bold text-white">Rp 15.000</span>
                            <span class="text-zinc-500 text-sm">/jam</span>
                        </div>
                        <ul class="space-y-2.5 text-sm text-zinc-300 mb-8 flex-1">
                            <li>PC RTX 3060 / PS5</li>
                            <li>Monitor 144Hz</li>
                            <li>Sofa standar</li>
                        </ul>
                        <a href="{{ $ctaRoute }}" class="w-full min-h-11 px-4 py-2.5 rounded-lg bg-zinc-800 hover:bg-emerald-600 text-white text-sm font-semibold transition-colors">
                            {{ $ctaLabel }}
                        </a>
                    </article>

                    <article class="bg-zinc-900 border border-zinc-800 border-l-[3px] border-l-emerald-500 rounded-xl p-6 sm:p-8 flex flex-col">
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <p class="text-emerald-400 text-xs font-semibold uppercase tracking-wider">VIP tier</p>
                            <span class="text-xs font-medium text-emerald-400">Rekomendasi</span>
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-2">HUB_VIP</h3>
                        <p class="text-zinc-400 text-sm mb-6 pb-6 border-b border-zinc-800">
                            Privasi ekstra untuk squad hingga 5 orang. Ruangan kedap suara dengan setup lebih lega.
                        </p>
                        <div class="mb-6 tabular-nums">
                            <span class="text-3xl font-bold text-white">Rp 25.000</span>
                            <span class="text-zinc-500 text-sm">/jam</span>
                        </div>
                        <ul class="space-y-2.5 text-sm text-zinc-300 mb-8 flex-1">
                            <li>PC RTX 4060 / PS5</li>
                            <li>Monitor 240Hz</li>
                            <li>AC dan air purifier dedicated</li>
                        </ul>
                        <a href="{{ $ctaRoute }}" class="w-full min-h-11 px-4 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-semibold transition-colors">
                            {{ $ctaLabel }}
                        </a>
                    </article>

                    <article class="bg-zinc-900 border border-zinc-800 rounded-xl p-6 sm:p-8 flex flex-col">
                        <p class="text-emerald-400 text-xs font-semibold uppercase tracking-wider mb-2">VVIP tier</p>
                        <h3 class="text-2xl font-bold text-white mb-2">HUB_VVIP</h3>
                        <p class="text-zinc-400 text-sm mb-6 pb-6 border-b border-zinc-800">
                            Pengalaman maksimal dengan home theater setup, VR Gear, serta fasilitas hiburan lengkap.
                        </p>
                        <div class="mb-6 tabular-nums">
                            <span class="text-3xl font-bold text-white">Rp 40.000</span>
                            <span class="text-zinc-500 text-sm">/jam</span>
                        </div>
                        <ul class="space-y-2.5 text-sm text-zinc-300 mb-8 flex-1">
                            <li>Konsol lengkap + VR Gear</li>
                            <li>TV OLED 65" + surround sound</li>
                            <li>Recliner sofa premium</li>
                        </ul>
                        <a href="{{ $ctaRoute }}" class="w-full min-h-11 px-4 py-2.5 rounded-lg bg-zinc-800 hover:bg-emerald-600 text-white text-sm font-semibold transition-colors">
                            {{ $ctaLabel }}
                        </a>
                    </article>
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t border-zinc-900 py-8 text-center text-zinc-500 text-sm px-4">
        <p>&copy; {{ date('Y') }} RYPER_HUB Console. All rights reserved.</p>
    </footer>

</body>
</html>

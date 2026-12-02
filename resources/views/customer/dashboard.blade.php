<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Customer - RYPER_HUB</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-zinc-950 text-zinc-100 font-sans antialiased min-h-dvh">

    <nav class="sticky top-0 w-full z-40 border-b border-zinc-800/80 bg-zinc-950/90 backdrop-blur-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-3.5 flex justify-between items-center gap-3">
            <a href="{{ route('customer.dashboard') }}" class="text-xl sm:text-2xl font-bold tracking-wider text-white">
                RYPER<span class="text-emerald-500">_</span>HUB
            </a>
            <div class="flex items-center gap-3 sm:gap-4 min-w-0">
                <span class="text-zinc-400 text-xs sm:text-sm truncate max-w-[140px] sm:max-w-none">
                    Halo, <span class="text-zinc-100 font-semibold">{{ Auth::user()->name }}</span>
                </span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" id="logout-btn"
                        class="min-h-10 px-3.5 py-2 rounded-lg text-xs font-medium text-zinc-400 hover:text-rose-400 hover:bg-zinc-800/70 border border-zinc-800 transition-colors">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="py-8 sm:py-12 max-w-7xl mx-auto px-4 sm:px-6 space-y-12">

        @if (session('success'))
            <div role="status" class="bg-zinc-900 border border-zinc-800 border-l-[3px] border-l-emerald-500 text-zinc-100 px-4 py-3.5 rounded-lg text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="bg-zinc-900 border border-zinc-800 border-l-[3px] border-l-rose-500 text-rose-400 px-4 py-3.5 rounded-lg text-sm">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <header class="border-b border-zinc-800 pb-6">
            <h1 class="text-2xl sm:text-3xl font-bold text-white tracking-tight mb-1">
                Pilih ruangan
            </h1>
            <p class="text-zinc-400 text-sm sm:text-base">
                Cek ketersediaan ruangan dan buat jadwal booking sesuai waktu bermain kamu.
            </p>
        </header>

        {{-- Booking aktif & terjadwal --}}
        @if ($myBookings->isNotEmpty())
            <section aria-labelledby="active-bookings-heading">
                <h2 id="active-bookings-heading" class="text-sm font-semibold text-zinc-300 mb-4">
                    Booking aktif kamu
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach ($myBookings as $booking)
                        <article class="bg-zinc-900 border border-zinc-800 border-l-[3px] {{ $booking->status === 'Active' ? 'border-l-emerald-500' : 'border-l-amber-500' }} rounded-xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="space-y-1 min-w-0">
                                <div class="text-white font-semibold text-sm">
                                    {{ $booking->hub->hub_number }} ({{ $booking->hub->tier }})
                                </div>
                                <div class="text-zinc-300 text-xs sm:text-sm tabular-nums">
                                    {{ $booking->start_time->format('d M Y, H:i') }} s/d {{ $booking->end_time->format('H:i') }}
                                </div>
                                <div class="text-zinc-400 text-xs tabular-nums">
                                    {{ $booking->duration_hours }} jam
                                    @if ($booking->addOnLabel())
                                        &middot; {{ $booking->addOnLabel() }}
                                    @endif
                                    &middot; Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                                </div>
                            </div>
                            <span class="text-xs font-semibold shrink-0 {{ $booking->status === 'Active' ? 'text-emerald-400' : 'text-amber-400' }}">
                                {{ $booking->status === 'Active' ? 'Berlangsung' : 'Terjadwal' }}
                            </span>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Katalog ruangan --}}
        <section aria-labelledby="rooms-catalog-heading">
            <h2 id="rooms-catalog-heading" class="text-sm font-semibold text-zinc-300 mb-6">
                Semua ruangan
            </h2>

            @if ($hubs->isEmpty())
                <div class="bg-zinc-900 border border-zinc-800 rounded-xl p-10 text-center text-sm text-zinc-400">
                    Belum ada ruangan yang tersedia saat ini. Silakan cek kembali beberapa saat lagi.
                </div>
            @else
                @foreach (['Standard', 'VIP', 'VVIP'] as $tier)
                    @php $tierHubs = $hubs->where('tier', $tier); @endphp
                    @if ($tierHubs->isNotEmpty())
                        <div class="mb-10 last:mb-0">
                            <div class="flex items-center gap-3 mb-4">
                                <h3 class="text-emerald-400 font-semibold text-xs uppercase tracking-wider">{{ $tier }} tier</h3>
                                <div class="flex-1 h-px bg-zinc-800"></div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                                @foreach ($tierHubs as $hub)
                                    @php
                                        $isAvailable = $hub->status === 'Tersedia';
                                        $isMaintenance = $hub->status === 'Maintenance';
                                        $activeSession = $hub->transactions->first();
                                        $statusLabel = match ($hub->status) {
                                            'Tersedia' => 'Tersedia',
                                            'Maintenance' => 'Maintenance',
                                            default => 'Sedang dipakai',
                                        };
                                        $statusColor = match ($hub->status) {
                                            'Tersedia' => 'text-emerald-400',
                                            'Maintenance' => 'text-amber-400',
                                            default => 'text-rose-400',
                                        };
                                    @endphp
                                    <article class="bg-zinc-900 border border-zinc-800 rounded-xl p-5 flex flex-col gap-4 {{ $isMaintenance ? 'opacity-60' : 'hover:border-zinc-700' }} transition-colors">
                                        <div class="flex justify-between items-start gap-2">
                                            <div>
                                                <p class="text-xs text-zinc-500 mb-0.5">{{ $hub->tier }}</p>
                                                <h4 class="text-xl font-bold text-white">{{ $hub->hub_number }}</h4>
                                            </div>
                                            <div class="text-right shrink-0">
                                                <span class="block text-xs font-semibold {{ $statusColor }}">
                                                    {{ $statusLabel }}
                                                </span>
                                                @if ($hub->status === 'Disewa' && $activeSession && $activeSession->end_time->isFuture())
                                                    <span class="block text-[11px] text-zinc-400 tabular-nums mt-0.5">
                                                        Kosong pukul {{ $activeSession->end_time->format('H:i') }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="text-2xl font-bold text-white tabular-nums">
                                            Rp {{ number_format($hub->price_per_hour, 0, ',', '.') }}
                                            <span class="text-zinc-500 text-xs font-normal">/jam</span>
                                        </div>

                                        <p class="text-zinc-400 text-xs leading-relaxed flex-1">
                                            {{ $hub->facilities }}
                                        </p>

                                        @if ($isAvailable)
                                            <a href="{{ route('customer.booking', $hub->id) }}" id="book-hub-{{ $hub->id }}"
                                                class="inline-flex items-center justify-center text-center w-full min-h-11 px-4 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-sm transition-colors">
                                                Booking sekarang
                                            </a>
                                        @elseif ($hub->status === 'Disewa')
                                            <a href="{{ route('customer.booking', $hub->id) }}" id="book-hub-{{ $hub->id }}"
                                                class="inline-flex items-center justify-center gap-2 text-center w-full min-h-11 px-4 py-2.5 rounded-lg border border-emerald-500/60 bg-emerald-500/10 hover:bg-emerald-600 hover:border-emerald-600 text-emerald-400 hover:text-white font-semibold text-sm transition-colors">
                                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                                <span>Jadwalkan nanti</span>
                                            </a>
                                        @else
                                            <button type="button" disabled
                                                class="w-full min-h-11 px-4 py-2.5 rounded-lg bg-zinc-800/50 text-zinc-500 font-medium text-sm cursor-not-allowed">
                                                Dalam perbaikan
                                            </button>
                                        @endif
                                    </article>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endforeach
            @endif
        </section>

        {{-- Riwayat transaksi pribadi --}}
        @if ($pastBookings->isNotEmpty())
            <section aria-labelledby="past-bookings-heading">
                <h2 id="past-bookings-heading" class="text-sm font-semibold text-zinc-300 mb-4">
                    Riwayat transaksi terakhir
                </h2>
                <div class="bg-zinc-900 border border-zinc-800 rounded-xl divide-y divide-zinc-800/80">
                    @foreach ($pastBookings as $history)
                        <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div>
                                <p class="text-sm font-medium text-zinc-200">
                                    {{ $history->hub?->hub_number ?? 'Ruangan' }} ({{ $history->hub?->tier ?? '-' }})
                                </p>
                                <p class="text-xs text-zinc-500 tabular-nums">
                                    {{ $history->start_time->format('d M Y, H:i') }} &middot; {{ $history->duration_hours }} jam
                                    @if ($history->addOnLabel())
                                        &middot; {{ $history->addOnLabel() }}
                                    @endif
                                </p>
                            </div>
                            <div class="flex items-center justify-between sm:justify-end gap-4">
                                <span class="text-sm font-semibold text-zinc-200 tabular-nums">
                                    Rp {{ number_format($history->total_price, 0, ',', '.') }}
                                </span>
                                <span class="text-xs font-medium text-zinc-400">Selesai</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

    </main>
</body>
</html>

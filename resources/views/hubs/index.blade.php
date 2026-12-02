@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard ruangan')

@section('content')
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8 pb-6 border-b border-zinc-800">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-white tracking-tight">Gaming Hub Console</h1>
            <p class="text-zinc-400 mt-1 text-sm">Monitoring status ruangan, sesi aktif, dan ketersediaan fasilitas.</p>
        </div>

        <a href="{{ route('hubs.create') }}"
            class="inline-flex items-center justify-center text-center w-full sm:w-auto min-h-11 px-5 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-semibold transition-colors">
            + Tambah ruangan
        </a>
    </div>

    @if (session('success'))
        <div role="status" class="mb-6 bg-zinc-900 border border-zinc-800 border-l-[3px] border-l-emerald-500 text-zinc-100 px-4 py-3.5 rounded-lg text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div role="alert" class="mb-6 bg-zinc-900 border border-zinc-800 border-l-[3px] border-l-rose-500 text-rose-400 px-4 py-3.5 rounded-lg text-sm">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Statistik ringkas --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-6 mb-8">
        <div class="bg-zinc-900 border border-zinc-800 rounded-xl p-5 sm:p-6">
            <p class="text-xs font-medium text-zinc-400 mb-2">Ruangan aktif</p>
            <p class="text-2xl sm:text-3xl font-bold text-white tabular-nums">
                <span class="text-emerald-400">{{ $activeRooms }}</span>
                <span class="text-base text-zinc-500 font-medium">/ {{ $hubs->count() }}</span>
            </p>
        </div>

        <div class="bg-zinc-900 border border-zinc-800 rounded-xl p-5 sm:p-6">
            <p class="text-xs font-medium text-zinc-400 mb-2">Total transaksi</p>
            <p class="text-2xl sm:text-3xl font-bold text-white tabular-nums">{{ $totalTransactions }}</p>
        </div>

        <div class="bg-zinc-900 border border-zinc-800 rounded-xl p-5 sm:p-6">
            <p class="text-xs font-medium text-zinc-400 mb-2">Total pendapatan</p>
            <p class="text-2xl sm:text-3xl font-bold text-emerald-400 tabular-nums">
                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
            </p>
        </div>
    </div>

    {{-- Daftar ruangan --}}
    @if ($hubs->isEmpty())
        <div class="bg-zinc-900 border border-zinc-800 rounded-xl p-10 text-center">
            <p class="text-zinc-300 font-medium mb-2">Belum ada ruangan terdaftar.</p>
            <p class="text-zinc-500 text-sm mb-6">Tambahkan ruangan pertama untuk mulai menerima transaksi atau booking.</p>
            <a href="{{ route('hubs.create') }}"
                class="inline-flex items-center justify-center text-center min-h-11 px-5 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-semibold transition-colors">
                + Tambah ruangan
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
            @foreach ($hubs as $hub)
                @php
                    $activeTx = $hub->transactions->first();
                    $accentClass = match ($hub->status) {
                        'Disewa' => 'border-l-[3px] border-l-rose-500',
                        'Maintenance' => 'border-l-[3px] border-l-amber-500',
                        default => '',
                    };
                @endphp
                <article class="bg-zinc-900 border border-zinc-800 {{ $accentClass }} rounded-xl p-5 flex flex-col h-full">
                    <div class="flex justify-between items-start gap-2 mb-4">
                        <span class="text-xs font-semibold text-emerald-400">{{ $hub->tier }}</span>
                        <span class="text-xs text-zinc-400 tabular-nums">
                            Rp {{ number_format($hub->price_per_hour, 0, ',', '.') }}/jam
                        </span>
                    </div>

                    <h2 class="text-xl font-bold text-white tracking-tight mb-1">{{ $hub->hub_number }}</h2>
                    <p class="text-zinc-400 text-xs leading-relaxed mb-5 min-h-[2.25rem]">{{ $hub->facilities }}</p>

                    @if ($hub->status === 'Disewa' && $activeTx)
                        <div class="mb-4 bg-zinc-950 rounded-lg p-3 border border-zinc-800">
                            <div class="flex justify-between items-center text-xs text-zinc-400 mb-1.5 gap-2">
                                <span class="truncate">Penyewa: <strong class="text-zinc-200 font-medium">{{ $activeTx->customer_name }}</strong></span>
                            </div>
                            <p class="text-xs text-zinc-500 mb-0.5">Sisa waktu</p>
                            <p class="countdown-timer text-lg font-bold text-rose-400 tabular-nums"
                                data-endtime="{{ $activeTx->end_time->toIso8601String() }}"
                                data-formid="stop-form-{{ $hub->id }}">
                                --:--:--
                            </p>
                        </div>
                    @endif

                    <div class="mt-auto pt-4 border-t border-zinc-800/80 flex items-center justify-between gap-2">
                        @if ($hub->status === 'Tersedia')
                            <span class="text-xs font-semibold text-emerald-400">Tersedia</span>
                            <div class="flex items-center gap-2">
                                <form action="{{ route('hubs.update', $hub->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="Maintenance">
                                    <button type="submit"
                                        class="min-h-9 px-2.5 py-1.5 rounded-md text-xs font-medium text-zinc-400 hover:text-amber-400 hover:bg-zinc-800 transition-colors">
                                        Maintenance
                                    </button>
                                </form>
                                <a href="{{ route('transactions.create', ['hub' => $hub->id]) }}"
                                    class="inline-flex items-center justify-center text-center min-h-9 px-3.5 py-1.5 rounded-md bg-zinc-100 hover:bg-emerald-500 text-zinc-900 hover:text-white text-xs font-semibold transition-colors">
                                    Sewa
                                </a>
                            </div>
                        @elseif ($hub->status === 'Disewa')
                            <span class="text-xs font-semibold text-rose-400">Disewa</span>
                            <form id="stop-form-{{ $hub->id }}" action="{{ route('hubs.update', $hub->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="Tersedia">
                                <button type="submit"
                                    class="min-h-9 px-3.5 py-1.5 rounded-md border border-zinc-700 text-zinc-300 hover:text-rose-400 hover:border-rose-500/60 hover:bg-zinc-800/70 text-xs font-semibold transition-colors">
                                    Selesai
                                </button>
                            </form>
                        @else
                            <span class="text-xs font-semibold text-amber-400">Maintenance</span>
                            <form action="{{ route('hubs.update', $hub->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="Tersedia">
                                <button type="submit"
                                    class="min-h-9 px-3.5 py-1.5 rounded-md border border-zinc-700 text-zinc-300 hover:text-emerald-400 hover:border-emerald-500/60 hover:bg-zinc-800/70 text-xs font-semibold transition-colors">
                                    Aktifkan
                                </button>
                            </form>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    @endif
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const timers = document.querySelectorAll('.countdown-timer');
        if (!timers.length) return;

        let autoSubmitting = false;

        function updateTimers() {
            const now = Date.now();
            timers.forEach(function (timer) {
                const endTimeRaw = timer.getAttribute('data-endtime');
                const endTime = new Date(endTimeRaw).getTime();
                if (Number.isNaN(endTime)) return;

                const distance = endTime - now;

                if (distance > 0) {
                    const hours = Math.floor(distance / (1000 * 60 * 60));
                    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                    timer.textContent =
                        String(hours).padStart(2, '0') + ':' +
                        String(minutes).padStart(2, '0') + ':' +
                        String(seconds).padStart(2, '0');
                } else {
                    timer.textContent = 'Waktu habis';
                    timer.classList.replace('text-rose-400', 'text-rose-300');

                    const formId = timer.getAttribute('data-formid');
                    const stopForm = formId ? document.getElementById(formId) : null;
                    if (stopForm && !autoSubmitting) {
                        autoSubmitting = true;
                        stopForm.submit();
                    }
                }
            });
        }

        updateTimers();
        setInterval(updateTimers, 1000);
    });
</script>
@endpush

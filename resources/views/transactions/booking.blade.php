@extends('layouts.app')

@section('title', 'Daftar Reservasi')
@section('page_title', 'Daftar reservasi')

@section('content')
    <div class="mb-8 pb-6 border-b border-zinc-800">
        <h1 class="text-2xl sm:text-3xl font-bold text-white tracking-tight">Daftar reservasi</h1>
        <p class="text-zinc-400 mt-1 text-sm">Pelanggan yang telah menjadwalkan sesi bermain.</p>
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

    <div tabindex="0" role="region" aria-labelledby="booking-table-caption"
        class="table-wrapper bg-zinc-900 border border-zinc-800 rounded-xl">
        <table class="responsive-table text-left">
            <caption id="booking-table-caption" class="sr-only">Daftar reservasi ruangan</caption>
            <thead>
                <tr class="border-b border-zinc-800 bg-zinc-900/90">
                    <th scope="col" class="px-4 py-3.5 text-xs font-semibold text-zinc-400">Pelanggan</th>
                    <th scope="col" class="px-4 py-3.5 text-xs font-semibold text-zinc-400">Ruangan</th>
                    <th scope="col" class="px-4 py-3.5 text-xs font-semibold text-zinc-400">Jadwal main</th>
                    <th scope="col" class="px-4 py-3.5 text-xs font-semibold text-zinc-400">Durasi</th>
                    <th scope="col" class="px-4 py-3.5 text-xs font-semibold text-zinc-400">Total</th>
                    <th scope="col" class="px-4 py-3.5 text-xs font-semibold text-zinc-400 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-800/70">
                @forelse ($bookings as $booking)
                    @php
                        $canStart = $booking->hub && $booking->hub->status === 'Tersedia';
                    @endphp
                    <tr class="hover:bg-zinc-800/30 transition-colors">
                        <th scope="row" class="px-4 py-4 font-semibold text-white text-sm">
                            {{ $booking->customer_name }}
                        </th>
                        <td data-label="Ruangan" class="px-4 py-4 text-sm text-zinc-300">
                            <span>{{ $booking->hub->hub_number }} ({{ $booking->hub->tier }})</span>
                            @if (! $canStart && $booking->hub)
                                <span class="block text-xs text-amber-400">Status: {{ $booking->hub->status }}</span>
                            @endif
                        </td>
                        <td data-label="Jadwal main" class="px-4 py-4 text-sm text-zinc-300 tabular-nums">
                            {{ $booking->start_time->format('d M Y, H:i') }}
                        </td>
                        <td data-label="Durasi" class="px-4 py-4 text-sm text-zinc-300 tabular-nums">
                            {{ $booking->duration_hours }} jam
                        </td>
                        <td data-label="Total" class="px-4 py-4 text-sm text-zinc-200 font-medium tabular-nums">
                            Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                        </td>
                        <td data-label="Aksi" class="px-4 py-4 text-right">
                            @if ($canStart)
                                <form action="{{ route('transactions.start', $booking->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit"
                                        class="min-h-9 px-3.5 py-1.5 rounded-md bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold transition-colors">
                                        Mulai sesi
                                    </button>
                                </form>
                            @else
                                <button type="button" disabled
                                    class="min-h-9 px-3.5 py-1.5 rounded-md bg-zinc-800 text-zinc-500 text-xs font-medium cursor-not-allowed">
                                    Ruangan sibuk
                                </button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" data-empty="true" class="p-10 text-center text-zinc-500 text-sm">
                            Tidak ada jadwal reservasi untuk saat ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

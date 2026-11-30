@extends('layouts.app')

@section('title', 'Laporan Keuangan')
@section('page_title', 'Laporan keuangan')

@section('content')
    <div class="mb-8 pb-6 border-b border-zinc-800">
        <h1 class="text-2xl sm:text-3xl font-bold text-white tracking-tight">Laporan keuangan</h1>
        <p class="text-zinc-400 mt-1 text-sm">Ringkasan pendapatan dari transaksi yang telah selesai.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-6 mb-8">
        <div class="bg-zinc-900 border border-zinc-800 rounded-xl p-5 sm:p-6">
            <p class="text-xs font-medium text-zinc-400 mb-2">Pendapatan 7 hari terakhir</p>
            <p class="text-2xl sm:text-3xl font-bold text-emerald-400 tabular-nums">
                Rp {{ number_format($revenueLast7Days, 0, ',', '.') }}
            </p>
        </div>

        <div class="bg-zinc-900 border border-zinc-800 rounded-xl p-5 sm:p-6">
            <p class="text-xs font-medium text-zinc-400 mb-2">Sesi selesai (7 hari)</p>
            <p class="text-2xl sm:text-3xl font-bold text-white tabular-nums">{{ $completedCount7Days }}</p>
        </div>

        <div class="bg-zinc-900 border border-zinc-800 rounded-xl p-5 sm:p-6">
            <p class="text-xs font-medium text-zinc-400 mb-2">Rata-rata per transaksi</p>
            <p class="text-2xl sm:text-3xl font-bold text-white tabular-nums">
                Rp {{ number_format($avgTransactionValue, 0, ',', '.') }}
            </p>
        </div>
    </div>

    <section class="bg-zinc-900 border border-zinc-800 rounded-xl p-5 sm:p-6 mb-8">
        <h2 class="text-sm font-semibold text-zinc-200 mb-4">Grafik pendapatan (7 hari terakhir)</h2>

        @if (empty($chartValues))
            <div class="h-56 flex items-center justify-center border border-dashed border-zinc-800 rounded-lg text-sm text-zinc-500 text-center px-4">
                Belum ada transaksi selesai dalam 7 hari terakhir.
            </div>
        @else
            <div class="relative h-64 sm:h-80 lg:h-96 w-full">
                <canvas id="revenueChart"></canvas>
            </div>
        @endif
    </section>

    <section>
        <h2 class="text-sm font-semibold text-zinc-200 mb-4">Transaksi selesai terbaru</h2>
        <div tabindex="0" role="region" aria-labelledby="report-table-caption"
            class="table-wrapper bg-zinc-900 border border-zinc-800 rounded-xl">
            <table class="responsive-table text-left">
                <caption id="report-table-caption" class="sr-only">Daftar transaksi selesai terbaru</caption>
                <thead>
                    <tr class="border-b border-zinc-800 bg-zinc-900/90">
                        <th scope="col" class="px-4 py-3.5 text-xs font-semibold text-zinc-400">Pelanggan</th>
                        <th scope="col" class="px-4 py-3.5 text-xs font-semibold text-zinc-400">Ruangan</th>
                        <th scope="col" class="px-4 py-3.5 text-xs font-semibold text-zinc-400">Selesai</th>
                        <th scope="col" class="px-4 py-3.5 text-xs font-semibold text-zinc-400">Durasi</th>
                        <th scope="col" class="px-4 py-3.5 text-xs font-semibold text-zinc-400 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800/70">
                    @forelse ($recentTransactions as $tx)
                        <tr class="hover:bg-zinc-800/30 transition-colors">
                            <th scope="row" class="px-4 py-3.5 font-semibold text-white text-sm">
                                {{ $tx->customer_name }}
                            </th>
                            <td data-label="Ruangan" class="px-4 py-3.5 text-sm text-zinc-300">
                                {{ $tx->hub?->hub_number ?? '-' }}
                            </td>
                            <td data-label="Selesai" class="px-4 py-3.5 text-sm text-zinc-400 tabular-nums">
                                {{ $tx->end_time->format('d M Y, H:i') }}
                            </td>
                            <td data-label="Durasi" class="px-4 py-3.5 text-sm text-zinc-300 tabular-nums">
                                {{ $tx->duration_hours }} jam
                            </td>
                            <td data-label="Total" class="px-4 py-3.5 text-sm font-semibold text-emerald-400 text-right tabular-nums">
                                Rp {{ number_format($tx->total_price, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" data-empty="true" class="p-8 text-center text-zinc-500 text-sm">
                                Belum ada transaksi selesai yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection

@push('scripts')
@if (!empty($chartValues))
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const labels = @json($chartLabels);
            const data = @json($chartValues);
            const canvas = document.getElementById('revenueChart');
            if (!canvas || typeof Chart === 'undefined') return;

            new Chart(canvas.getContext('2d'), {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Pendapatan (Rp)',
                        data: data,
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.12)',
                        borderWidth: 2.5,
                        pointBackgroundColor: '#10b981',
                        tension: 0.3,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(255,255,255,0.06)' },
                            ticks: {
                                color: '#a1a1aa',
                                callback: function (value) {
                                    return 'Rp ' + Number(value).toLocaleString('id-ID');
                                }
                            }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { color: '#a1a1aa' }
                        }
                    }
                }
            });
        });
    </script>
@endif
@endpush

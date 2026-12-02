@extends('layouts.app')

@section('title', 'Form Sewa Ruangan')
@section('page_title', 'Sewa ruangan')

@section('content')
    <div class="max-w-xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('hubs.index') }}" class="text-sm font-medium text-zinc-400 hover:text-emerald-400 transition-colors">
                &larr; Kembali ke dashboard
            </a>
        </div>

        <div class="bg-zinc-900 border border-zinc-800 rounded-xl p-6 sm:p-8">
            <div class="mb-6 pb-6 border-b border-zinc-800 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <p class="text-xs font-semibold text-emerald-400 mb-1">{{ $hub->tier }} tier</p>
                    <h1 class="text-xl sm:text-2xl font-bold text-white">Form sewa {{ $hub->hub_number }}</h1>
                    <p class="text-xs text-zinc-400 mt-1">{{ $hub->facilities }}</p>
                </div>
                <div class="text-sm font-semibold text-zinc-200 tabular-nums shrink-0">
                    Rp {{ number_format($hub->price_per_hour, 0, ',', '.') }}/jam
                </div>
            </div>

            @if ($errors->any())
                <div role="alert" class="mb-6 bg-zinc-950 border border-zinc-800 border-l-[3px] border-l-rose-500 text-rose-400 px-4 py-3 rounded-lg text-sm">
                    <ul class="space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('transactions.store') }}" method="POST" class="space-y-5">
                @csrf
                <input type="hidden" name="hub_id" value="{{ $hub->id }}">

                <div>
                    <label for="customer_name" class="block text-sm font-medium text-zinc-300 mb-2">Nama pelanggan</label>
                    <input type="text" name="customer_name" id="customer_name" value="{{ old('customer_name') }}" required autofocus
                        placeholder="Masukkan nama pelanggan"
                        class="w-full min-h-11 bg-zinc-950 border border-zinc-800 rounded-lg px-3.5 py-2.5 text-zinc-100 placeholder-zinc-600 focus:outline-none focus:border-emerald-500 transition-colors">
                </div>

                <div>
                    <label for="start_time" class="block text-sm font-medium text-zinc-300 mb-2">Waktu mulai</label>
                    <input type="datetime-local" name="start_time" id="start_time"
                        value="{{ old('start_time', now()->format('Y-m-d\TH:i')) }}" required
                        aria-describedby="start-time-help"
                        class="w-full min-h-11 bg-zinc-950 border border-zinc-800 rounded-lg px-3.5 py-2.5 text-zinc-100 tabular-nums focus:outline-none focus:border-emerald-500 transition-colors">
                    <p id="start-time-help" class="text-xs text-zinc-500 mt-1.5">
                        Biarkan waktu sekarang untuk langsung mulai, atau pilih waktu mendatang untuk reservasi.
                    </p>
                </div>

                <div>
                    <label for="duration_hours" class="block text-sm font-medium text-zinc-300 mb-2">Durasi main (jam)</label>
                    <input type="number" name="duration_hours" id="duration_hours" min="1" max="24"
                        value="{{ old('duration_hours', 1) }}" required
                        class="w-full min-h-11 bg-zinc-950 border border-zinc-800 rounded-lg px-3.5 py-2.5 text-zinc-100 tabular-nums focus:outline-none focus:border-emerald-500 transition-colors">
                </div>

                <div>
                    <label for="add_on" class="block text-sm font-medium text-zinc-300 mb-2">Fasilitas tambahan (opsional)</label>
                    <select name="add_on" id="add_on"
                        class="w-full min-h-11 bg-zinc-950 border border-zinc-800 rounded-lg px-3.5 py-2.5 text-zinc-100 focus:outline-none focus:border-emerald-500 transition-colors">
                        <option value="" data-price="0">Tanpa tambahan</option>
                        @foreach ($addOns as $key => $item)
                            <option value="{{ $key }}" data-price="{{ $item['price'] }}" {{ old('add_on') === $key ? 'selected' : '' }}>
                                {{ $item['label'] }} (+Rp {{ number_format($item['price'], 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="bg-zinc-950 border border-zinc-800 rounded-lg p-4 flex justify-between items-center gap-4">
                    <span class="text-sm text-zinc-400">Estimasi total</span>
                    <span id="admin-price-display" class="text-xl font-bold text-emerald-400 tabular-nums">
                        Rp {{ number_format($hub->price_per_hour, 0, ',', '.') }}
                    </span>
                </div>

                <div class="pt-2 flex flex-col-reverse sm:flex-row gap-3">
                    <a href="{{ route('hubs.index') }}"
                        class="inline-flex items-center justify-center text-center w-full sm:w-1/3 min-h-11 px-4 py-2.5 rounded-lg bg-zinc-800 hover:bg-zinc-700 text-zinc-200 hover:text-white text-sm font-medium transition-colors">
                        Batal
                    </a>
                    <button type="submit"
                        class="w-full sm:w-2/3 min-h-11 px-4 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-semibold transition-colors">
                        Proses transaksi
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const pricePerHour = {{ $hub->price_per_hour }};
        const durationInput = document.getElementById('duration_hours');
        const addOnSelect = document.getElementById('add_on');
        const priceDisplay = document.getElementById('admin-price-display');

        function updateTotal() {
            const hours = Math.max(0, parseInt(durationInput.value, 10) || 0);
            const addOnPrice = parseInt(addOnSelect.selectedOptions[0]?.dataset?.price || '0', 10);
            const total = (hours * pricePerHour) + addOnPrice;
            priceDisplay.textContent = 'Rp ' + total.toLocaleString('id-ID');
        }

        durationInput?.addEventListener('input', updateTotal);
        addOnSelect?.addEventListener('change', updateTotal);
        updateTotal();
    });
</script>
@endpush

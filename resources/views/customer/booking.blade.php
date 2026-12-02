<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking {{ $hub->hub_number }} - RYPER_HUB</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-zinc-950 text-zinc-100 font-sans antialiased min-h-dvh">

    <nav class="sticky top-0 w-full z-40 border-b border-zinc-800/80 bg-zinc-950/90 backdrop-blur-md">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 py-3.5 flex justify-between items-center gap-3">
            <a href="{{ route('customer.dashboard') }}" class="min-h-10 px-2 py-1.5 text-zinc-300 hover:text-emerald-400 transition-colors font-medium text-sm">
                &larr; Kembali ke dashboard
            </a>
            <span class="text-base sm:text-lg font-bold tracking-wider text-white">
                RYPER<span class="text-emerald-500">_</span>HUB
            </span>
        </div>
    </nav>

    <main class="py-8 sm:py-12 max-w-4xl mx-auto px-4 sm:px-6">

        @if ($errors->any())
            <div role="alert" class="mb-6 bg-zinc-900 border border-zinc-800 border-l-[3px] border-l-rose-500 text-rose-400 px-4 py-3.5 rounded-lg text-sm">
                <ul class="space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-5 gap-6 sm:gap-8">

            {{-- Info ruangan --}}
            <aside class="lg:col-span-2">
                <div class="bg-zinc-900 border border-zinc-800 rounded-xl p-6 lg:sticky lg:top-24">
                    <p class="text-emerald-400 text-xs font-semibold uppercase tracking-wider mb-1">{{ $hub->tier }} tier</p>
                    <h2 class="text-2xl font-bold text-white mb-1">{{ $hub->hub_number }}</h2>
                    <p class="text-zinc-400 text-sm mb-6 pb-6 border-b border-zinc-800">{{ $hub->facilities }}</p>

                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between gap-4">
                            <span class="text-zinc-400">Harga sewa</span>
                            <span class="font-semibold text-white tabular-nums">
                                Rp {{ number_format($hub->price_per_hour, 0, ',', '.') }}/jam
                            </span>
                        </div>
                        <div class="flex justify-between gap-4">
                            <span class="text-zinc-400">Status saat ini</span>
                            <span class="font-semibold {{ $hub->status === 'Tersedia' ? 'text-emerald-400' : 'text-rose-400' }}">
                                {{ $hub->status === 'Tersedia' ? 'Tersedia' : 'Sedang dipakai' }}
                            </span>
                        </div>
                    </div>

                    <div class="mt-6 pt-6 border-t border-zinc-800">
                        <p class="text-zinc-400 text-xs mb-1">Estimasi total</p>
                        <div id="price-display" class="text-2xl sm:text-3xl font-bold text-emerald-400 tabular-nums">
                            Rp {{ number_format($hub->price_per_hour, 0, ',', '.') }}
                        </div>
                        <div id="price-breakdown" class="text-zinc-500 text-xs mt-1 tabular-nums"></div>
                    </div>
                </div>
            </aside>

            {{-- Form booking --}}
            <section class="lg:col-span-3 bg-zinc-900 border border-zinc-800 rounded-xl p-6 sm:p-8">
                <div class="mb-6 pb-6 border-b border-zinc-800">
                    <h1 class="text-2xl font-bold text-white mb-1">Form booking</h1>
                    <p class="text-zinc-400 text-sm">Tentukan waktu mulai, durasi bermain, dan fasilitas tambahan bila perlu.</p>
                </div>

                <form action="{{ route('customer.store') }}" method="POST" id="booking-form" class="space-y-5">
                    @csrf
                    <input type="hidden" name="hub_id" value="{{ $hub->id }}">

                    <div>
                        <label for="customer_name" class="block text-sm font-medium text-zinc-300 mb-2">Nama kamu</label>
                        <input type="text" id="customer_name" value="{{ Auth::user()->name }}" readonly
                            class="w-full min-h-11 bg-zinc-950/60 border border-zinc-800 rounded-lg px-3.5 py-2.5 text-zinc-400 cursor-not-allowed">
                    </div>

                    <div>
                        <label for="start_time" class="block text-sm font-medium text-zinc-300 mb-2">Tanggal & waktu mulai</label>
                        <input type="datetime-local" name="start_time" id="start_time" required
                            value="{{ old('start_time', $suggestedStartTime->format('Y-m-d\TH:i')) }}"
                            min="{{ now()->format('Y-m-d\TH:i') }}"
                            class="w-full min-h-11 bg-zinc-950 border border-zinc-800 rounded-lg px-3.5 py-2.5 text-zinc-100 tabular-nums focus:outline-none focus:border-emerald-500 transition-colors">
                        @if ($activeTransaction && $activeTransaction->end_time->isFuture())
                            <p class="text-xs text-zinc-400 mt-1.5 tabular-nums">
                                Ruangan sedang dipakai hingga pukul {{ $activeTransaction->end_time->format('H:i') }}. Waktu mulai sudah disarankan setelah sesi selesai.
                            </p>
                        @endif
                    </div>

                    <div>
                        <label for="duration_hours" class="block text-sm font-medium text-zinc-300 mb-2">Durasi (jam)</label>
                        <div class="flex items-center gap-3">
                            <input type="number" name="duration_hours" id="duration_hours" required
                                min="1" max="24" value="{{ old('duration_hours', 1) }}"
                                class="w-full min-h-11 bg-zinc-950 border border-zinc-800 rounded-lg px-3.5 py-2.5 text-zinc-100 text-lg font-semibold tabular-nums focus:outline-none focus:border-emerald-500 transition-colors">
                            <span class="text-zinc-400 text-sm shrink-0">jam</span>
                        </div>
                    </div>

                    <div>
                        <label for="add_on" class="block text-sm font-medium text-zinc-300 mb-2">Add-on (opsional)</label>
                        <select name="add_on" id="add_on"
                            class="w-full min-h-11 bg-zinc-950 border border-zinc-800 rounded-lg px-3.5 py-2.5 text-zinc-100 focus:outline-none focus:border-emerald-500 transition-colors">
                            <option value="" data-price="0">Tanpa add-on</option>
                            @foreach ($addOns as $key => $item)
                                <option value="{{ $key }}" data-price="{{ $item['price'] }}" {{ old('add_on') === $key ? 'selected' : '' }}>
                                    {{ $item['label'] }} (+Rp {{ number_format($item['price'], 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" id="confirm-booking-btn"
                        class="w-full min-h-12 bg-emerald-600 hover:bg-emerald-500 text-white py-3 px-4 rounded-lg font-semibold text-sm transition-colors tabular-nums">
                        Konfirmasi booking - Rp {{ number_format($hub->price_per_hour, 0, ',', '.') }}
                    </button>
                </form>
            </section>
        </div>
    </main>

    <script>
        const pricePerHour = {{ $hub->price_per_hour }};

        function formatRupiah(amount) {
            return 'Rp ' + amount.toLocaleString('id-ID');
        }

        function updatePrice() {
            const durationInput = document.getElementById('duration_hours');
            const duration = Math.max(0, parseInt(durationInput.value, 10) || 0);
            const addOnSelect = document.getElementById('add_on');
            const addOnPrice = parseInt(addOnSelect.selectedOptions[0]?.dataset?.price || '0', 10);

            const basePrice = duration * pricePerHour;
            const totalPrice = basePrice + addOnPrice;
            const formattedTotal = formatRupiah(totalPrice);

            document.getElementById('price-display').textContent = formattedTotal;
            document.getElementById('confirm-booking-btn').textContent = 'Konfirmasi booking - ' + formattedTotal;

            let breakdown = duration + ' jam x ' + formatRupiah(pricePerHour);
            if (addOnPrice > 0) {
                breakdown += ' + Add-on ' + formatRupiah(addOnPrice);
            }
            document.getElementById('price-breakdown').textContent = breakdown;
        }

        document.getElementById('duration_hours').addEventListener('input', updatePrice);
        document.getElementById('add_on').addEventListener('change', updatePrice);
        updatePrice();
    </script>

</body>
</html>

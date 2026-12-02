@extends('layouts.app')

@section('title', 'Tambah Ruangan')
@section('page_title', 'Tambah ruangan')

@section('content')
    <div class="max-w-lg mx-auto">
        <div class="mb-6">
            <a href="{{ route('hubs.index') }}" class="text-sm font-medium text-zinc-400 hover:text-emerald-400 transition-colors">
                &larr; Kembali ke dashboard
            </a>
        </div>

        <div class="bg-zinc-900 border border-zinc-800 rounded-xl p-6 sm:p-8">
            <h1 class="text-xl sm:text-2xl font-bold text-white mb-1">Setup ruangan baru</h1>
            <p class="text-zinc-400 text-sm mb-6 pb-6 border-b border-zinc-800">
                Fasilitas dan tarif per jam akan disesuaikan otomatis berdasarkan tier yang dipilih.
            </p>

            @if ($errors->any())
                <div role="alert" class="mb-6 bg-zinc-950 border border-zinc-800 border-l-[3px] border-l-rose-500 text-rose-400 px-4 py-3 rounded-lg text-sm">
                    <ul class="space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('hubs.store') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="hub_number" class="block text-sm font-medium text-zinc-300 mb-2">Nomor atau nama ruangan</label>
                    <input type="text" name="hub_number" id="hub_number" value="{{ old('hub_number') }}" required autofocus
                        placeholder="Contoh: HUB-03 atau VVIP-03"
                        class="w-full min-h-11 bg-zinc-950 border border-zinc-800 rounded-lg px-3.5 py-2.5 text-zinc-100 placeholder-zinc-600 focus:outline-none focus:border-emerald-500 transition-colors">
                </div>

                <div>
                    <label for="tier" class="block text-sm font-medium text-zinc-300 mb-2">Tier layanan</label>
                    <select name="tier" id="tier"
                        class="w-full min-h-11 bg-zinc-950 border border-zinc-800 rounded-lg px-3.5 py-2.5 text-zinc-100 focus:outline-none focus:border-emerald-500 transition-colors">
                        <option value="Standard" {{ old('tier', 'Standard') === 'Standard' ? 'selected' : '' }}>Standard (Rp 15.000/jam)</option>
                        <option value="VIP" {{ old('tier') === 'VIP' ? 'selected' : '' }}>VIP (Rp 25.000/jam)</option>
                        <option value="VVIP" {{ old('tier') === 'VVIP' ? 'selected' : '' }}>VVIP (Rp 40.000/jam)</option>
                    </select>
                    <p id="tier-preview" class="mt-2 text-xs text-zinc-400">
                        Fasilitas: PS5, DualSense
                    </p>
                </div>

                <div class="pt-4 flex flex-col-reverse sm:flex-row gap-3">
                    <a href="{{ route('hubs.index') }}"
                        class="inline-flex items-center justify-center text-center w-full sm:w-1/3 min-h-11 px-4 py-2.5 rounded-lg bg-zinc-800 hover:bg-zinc-700 text-zinc-200 hover:text-white text-sm font-medium transition-colors">
                        Batal
                    </a>
                    <button type="submit"
                        class="w-full sm:w-2/3 min-h-11 px-4 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-semibold transition-colors">
                        Simpan ruangan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tierSelect = document.getElementById('tier');
        const preview = document.getElementById('tier-preview');
        const info = {
            Standard: 'Fasilitas: PS5, DualSense',
            VIP: 'Fasilitas: PS5, Nintendo Switch, Pro Controller',
            VVIP: 'Fasilitas: PS5, Nintendo, VR Gear, Netflix 4K'
        };

        function updatePreview() {
            preview.textContent = info[tierSelect.value] || '';
        }

        tierSelect?.addEventListener('change', updatePreview);
        updatePreview();
    });
</script>
@endpush

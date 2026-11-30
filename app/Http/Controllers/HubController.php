<?php

namespace App\Http\Controllers;

use App\Models\Hub;
use App\Models\Transaction;
use Illuminate\Http\Request;

class HubController extends Controller
{
    public function index()
    {
        $hubs = Hub::with(['transactions' => function ($query) {
            $query->where('status', 'Active')->latest('start_time');
        }])
            ->orderByRaw("CASE tier WHEN 'Standard' THEN 1 WHEN 'VIP' THEN 2 WHEN 'VVIP' THEN 3 ELSE 4 END")
            ->orderBy('hub_number', 'asc')
            ->get();

        $activeRooms = Hub::where('status', 'Disewa')->count();
        $totalTransactions = Transaction::count();
        $totalRevenue = Transaction::sum('total_price');

        return view('hubs.index', compact(
            'hubs', 'activeRooms', 'totalTransactions', 'totalRevenue'
        ));
    }

    /**
     * Tampilkan form tambah ruangan.
     */
    public function create()
    {
        return view('hubs.create');
    }

    /**
     * Simpan ruangan baru ke database.
     */
    public function store(Request $request)
    {
        $request->merge([
            'hub_number' => trim((string) $request->hub_number),
        ]);

        $validated = $request->validate([
            'hub_number' => 'required|string|max:50|unique:hubs,hub_number',
            'tier' => 'required|in:Standard,VIP,VVIP',
        ]);

        $tierSettings = [
            'Standard' => ['price' => 15000, 'features' => 'PS5, DualSense'],
            'VIP' => ['price' => 25000, 'features' => 'PS5, Nintendo Switch, Pro Controller'],
            'VVIP' => ['price' => 40000, 'features' => 'PS5, Nintendo, VR Gear, Netflix 4K'],
        ];

        $settings = $tierSettings[$validated['tier']];

        $hub = Hub::create([
            'hub_number' => $validated['hub_number'],
            'tier' => $validated['tier'],
            'facilities' => $settings['features'],
            'price_per_hour' => $settings['price'],
            'status' => 'Tersedia',
        ]);

        return redirect()
            ->route('hubs.index')
            ->with('success', 'Ruangan ' . $hub->hub_number . ' berhasil ditambahkan.');
    }

    /**
     * Perbarui status ruangan dan selesaikan transaksi aktif bila perlu.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:Tersedia,Disewa,Maintenance',
        ]);

        $hub = Hub::findOrFail($id);
        $hub->update(['status' => $validated['status']]);

        if (in_array($validated['status'], ['Tersedia', 'Maintenance'], true)) {
            Transaction::where('hub_id', $hub->id)
                ->where('status', 'Active')
                ->update([
                    'status' => 'Completed',
                    'end_time' => now(),
                ]);
        }

        $message = $validated['status'] === 'Tersedia'
            ? 'Status ruangan ' . $hub->hub_number . ' diperbarui menjadi Tersedia.'
            : 'Status ruangan ' . $hub->hub_number . ' diperbarui menjadi ' . $validated['status'] . '.';

        return redirect()
            ->route('hubs.index')
            ->with('success', $message);
    }
}
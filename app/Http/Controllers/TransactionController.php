<?php

namespace App\Http\Controllers;

use App\Models\Hub;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * Tampilkan form transaksi kasir untuk ruangan tertentu.
     */
    public function create(Request $request)
    {
        $hub = Hub::findOrFail($request->query('hub'));
        $addOns = Transaction::ADD_ONS;

        return view('transactions.create', compact('hub', 'addOns'));
    }

    /**
     * Simpan transaksi baru dari kasir admin.
     */
    public function store(Request $request)
    {
        $addOnRule = 'nullable|in:' . implode(',', array_keys(Transaction::ADD_ONS));

        $validated = $request->validate([
            'hub_id' => 'required|exists:hubs,id',
            'customer_name' => 'required|string|max:120',
            'start_time' => 'required|date',
            'duration_hours' => 'required|integer|min:1|max:24',
            'add_on' => $addOnRule,
        ]);

        $hub = Hub::findOrFail($validated['hub_id']);

        if ($hub->status === 'Maintenance') {
            return back()
                ->withErrors(['msg' => 'Ruangan sedang dalam status Maintenance dan belum dapat disewa.'])
                ->withInput();
        }

        $durationHours = (int) $validated['duration_hours'];
        $startTime = Carbon::parse($validated['start_time']);
        $endTime = (clone $startTime)->addHours($durationHours);

        // Toleransi 1 menit untuk sesi langsung mulai; lebih dari itu dianggap reservasi terjadwal
        $status = $startTime->greaterThan(now()->addMinute()) ? 'Booked' : 'Active';

        if ($status === 'Active' && $hub->status === 'Disewa') {
            return back()
                ->withErrors(['msg' => 'Ruangan sedang dipakai saat ini. Pilih waktu mulai mendatang atau hentikan sesi aktif lebih dulu.'])
                ->withInput();
        }

        $conflict = Transaction::where('hub_id', $hub->id)
            ->whereIn('status', ['Active', 'Booked'])
            ->where('start_time', '<', $endTime)
            ->where('end_time', '>', $startTime)
            ->exists();

        if ($conflict) {
            return back()
                ->withErrors(['msg' => 'Gagal: ruangan sudah dibooking pada rentang jam tersebut.'])
                ->withInput();
        }

        $addOnName = $validated['add_on'] ?? null;
        $addOnPrice = $addOnName ? Transaction::ADD_ONS[$addOnName]['price'] : 0;
        $totalPrice = ($durationHours * $hub->price_per_hour) + $addOnPrice;

        Transaction::create([
            'hub_id' => $hub->id,
            'customer_name' => trim($validated['customer_name']),
            'duration_hours' => $durationHours,
            'add_on_name' => $addOnName,
            'add_on_price' => $addOnPrice,
            'total_price' => $totalPrice,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'status' => $status,
        ]);

        if ($status === 'Active') {
            $hub->update(['status' => 'Disewa']);
        }

        $message = $status === 'Active'
            ? 'Sesi bermain di ' . $hub->hub_number . ' telah dimulai.'
            : 'Reservasi ' . $hub->hub_number . ' berhasil dijadwalkan.';

        return redirect()->route('hubs.index')->with('success', $message);
    }

    /**
     * Laporan pendapatan 7 hari terakhir dan ringkasan transaksi selesai.
     */
    public function report()
    {
        $since = now()->subDays(7);

        $chartData = Transaction::where('status', 'Completed')
            ->where('created_at', '>=', $since)
            ->selectRaw('DATE(created_at) as report_date, SUM(total_price) as total')
            ->groupByRaw('DATE(created_at)')
            ->orderByRaw('DATE(created_at) asc')
            ->get();

        $chartLabels = $chartData->pluck('report_date')->toArray();
        $chartValues = $chartData->pluck('total')->map(fn ($value) => (int) $value)->toArray();

        $revenueLast7Days = (int) Transaction::where('status', 'Completed')
            ->where('created_at', '>=', $since)
            ->sum('total_price');

        $completedCount7Days = Transaction::where('status', 'Completed')
            ->where('created_at', '>=', $since)
            ->count();

        $totalCompletedRevenue = (int) Transaction::where('status', 'Completed')->sum('total_price');
        $totalCompletedCount = Transaction::where('status', 'Completed')->count();
        $avgTransactionValue = $totalCompletedCount > 0
            ? (int) round($totalCompletedRevenue / $totalCompletedCount)
            : 0;

        $recentTransactions = Transaction::with('hub')
            ->where('status', 'Completed')
            ->latest('end_time')
            ->limit(10)
            ->get();

        return view('reports.index', compact(
            'chartLabels',
            'chartValues',
            'revenueLast7Days',
            'completedCount7Days',
            'totalCompletedRevenue',
            'avgTransactionValue',
            'recentTransactions'
        ));
    }

    /**
     * Daftar reservasi berstatus Booked.
     */
    public function bookingList()
    {
        $bookings = Transaction::with('hub')
            ->where('status', 'Booked')
            ->orderBy('start_time', 'asc')
            ->get();

        return view('transactions.booking', compact('bookings'));
    }

    /**
     * Mulai sesi dari daftar reservasi.
     */
    public function startBooking(string $id)
    {
        $transaction = Transaction::with('hub')->findOrFail($id);

        if ($transaction->status !== 'Booked') {
            return back()->withErrors(['msg' => 'Reservasi ini sudah diproses dan tidak berstatus Booked.']);
        }

        $hub = $transaction->hub;
        if (! $hub || $hub->status !== 'Tersedia') {
            return back()->withErrors(['msg' => 'Ruangan belum tersedia untuk dimulai. Hentikan sesi aktif atau cek status ruangan terlebih dahulu.']);
        }

        $newStart = now();
        $newEnd = (clone $newStart)->addHours((int) $transaction->duration_hours);

        $conflict = Transaction::where('hub_id', $hub->id)
            ->where('id', '!=', $transaction->id)
            ->whereIn('status', ['Active', 'Booked'])
            ->where('start_time', '<', $newEnd)
            ->where('end_time', '>', $newStart)
            ->exists();

        if ($conflict) {
            return back()->withErrors(['msg' => 'Tidak dapat memulai sesi karena bentrok dengan jadwal lain di ruangan ini.']);
        }

        $transaction->update([
            'status' => 'Active',
            'start_time' => $newStart,
            'end_time' => $newEnd,
        ]);

        $hub->update(['status' => 'Disewa']);

        return redirect()
            ->route('hubs.index')
            ->with('success', 'Reservasi atas nama ' . $transaction->customer_name . ' di ' . $hub->hub_number . ' telah dimulai.');
    }
}
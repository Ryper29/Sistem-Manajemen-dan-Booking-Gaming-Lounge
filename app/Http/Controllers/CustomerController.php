<?php

namespace App\Http\Controllers;

use App\Models\Hub;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    /**
     * Dashboard customer: tampilkan ruangan, booking aktif, dan riwayat singkat.
     */
    public function dashboard()
    {
        $hubs = Hub::with(['transactions' => function ($query) {
            $query->where('status', 'Active')->latest('end_time');
        }])
            ->orderByRaw("CASE tier WHEN 'Standard' THEN 1 WHEN 'VIP' THEN 2 WHEN 'VVIP' THEN 3 ELSE 4 END")
            ->orderBy('hub_number', 'asc')
            ->get();

        $myBookings = Transaction::where('user_id', Auth::id())
            ->whereIn('status', ['Active', 'Booked'])
            ->orderBy('start_time', 'asc')
            ->with('hub')
            ->get();

        $pastBookings = Transaction::where('user_id', Auth::id())
            ->where('status', 'Completed')
            ->orderBy('end_time', 'desc')
            ->with('hub')
            ->limit(5)
            ->get();

        return view('customer.dashboard', compact('hubs', 'myBookings', 'pastBookings'));
    }

    /**
     * Form booking customer untuk hub tertentu.
     */
    public function bookingForm(string $hubId)
    {
        $hub = Hub::findOrFail($hubId);

        if ($hub->status === 'Maintenance') {
            return redirect()
                ->route('customer.dashboard')
                ->withErrors(['msg' => 'Ruangan ' . $hub->hub_number . ' sedang dalam perbaikan dan belum dapat dibooking.']);
        }

        $addOns = Transaction::ADD_ONS;
        $activeTransaction = Transaction::where('hub_id', $hub->id)
            ->where('status', 'Active')
            ->latest('end_time')
            ->first();

        $suggestedStartTime = ($activeTransaction && $activeTransaction->end_time->isFuture())
            ? $activeTransaction->end_time
            : now();

        return view('customer.booking', compact('hub', 'addOns', 'activeTransaction', 'suggestedStartTime'));
    }

    /**
     * Simpan booking dari customer.
     */
    public function storeBooking(Request $request)
    {
        $addOnRule = 'nullable|in:' . implode(',', array_keys(Transaction::ADD_ONS));
        $minStartTime = now()->startOfMinute()->format('Y-m-d H:i:s');

        $validated = $request->validate([
            'hub_id' => 'required|exists:hubs,id',
            'start_time' => ['required', 'date', 'after_or_equal:' . $minStartTime],
            'duration_hours' => 'required|integer|min:1|max:24',
            'add_on' => $addOnRule,
        ]);

        $hub = Hub::findOrFail($validated['hub_id']);

        if ($hub->status === 'Maintenance') {
            return back()
                ->withErrors(['msg' => 'Ruangan sedang dalam status Maintenance dan belum dapat dibooking.'])
                ->withInput();
        }

        $durationHours = (int) $validated['duration_hours'];
        $startTime = Carbon::parse($validated['start_time']);
        $endTime = (clone $startTime)->addHours($durationHours);

        $status = $startTime->greaterThan(now()->addMinute()) ? 'Booked' : 'Active';

        if ($status === 'Active' && $hub->status !== 'Tersedia') {
            return back()
                ->withErrors(['msg' => 'Ruangan sedang dipakai saat ini. Pilih waktu mulai mendatang atau pilih ruangan lain.'])
                ->withInput();
        }

        $conflict = Transaction::where('hub_id', $hub->id)
            ->whereIn('status', ['Active', 'Booked'])
            ->where('start_time', '<', $endTime)
            ->where('end_time', '>', $startTime)
            ->exists();

        if ($conflict) {
            return back()
                ->withErrors(['msg' => 'Ruangan sudah dibooking orang lain pada jam tersebut. Pilih waktu lain.'])
                ->withInput();
        }

        $addOnName = $validated['add_on'] ?? null;
        $addOnPrice = $addOnName ? Transaction::ADD_ONS[$addOnName]['price'] : 0;
        $totalPrice = ($durationHours * $hub->price_per_hour) + $addOnPrice;

        Transaction::create([
            'user_id' => Auth::id(),
            'hub_id' => $hub->id,
            'customer_name' => Auth::user()->name,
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

        return redirect()
            ->route('customer.dashboard')
            ->with('success', 'Booking berhasil dibuat. Sampai jumpa di RYPER_HUB.');
    }
}

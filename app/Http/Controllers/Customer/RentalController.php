<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Rental;
use App\Models\Motor;
use Illuminate\Http\Request;
use Carbon\Carbon;

class RentalController extends Controller
{
    public function index()
    {
        $rentals = Rental::where('user_id', auth()->id())
            ->where('status', 'ongoing')
            ->with('motor')
            ->get();
        return view('customer.rentals.index', compact('rentals'));
    }

    public function history()
    {
        $rentals = Rental::where('user_id', auth()->id())
            ->where('status', 'returned')
            ->with('motor')
            ->get();
        return view('customer.rentals.history', compact('rentals'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'motor_id' => 'required|exists:motors,id',
            'tanggal_sewa' => 'required|date|after_or_equal:today',
            'tanggal_kembali' => 'required|date|after:tanggal_sewa',
        ]);

        $motor = Motor::findOrFail($request->motor_id);

        if ($motor->status !== 'available') {
            return redirect()->back()->with('error', 'Motor tidak tersedia.');
        }

        $tanggal_sewa = Carbon::parse($request->tanggal_sewa);
        $tanggal_kembali = Carbon::parse($request->tanggal_kembali);
        $durasi = $tanggal_sewa->diffInDays($tanggal_kembali);
        
        // At least 1 day
        if ($durasi == 0) $durasi = 1;

        $total_harga = $durasi * $motor->harga_sewa_per_hari;

        Rental::create([
            'user_id' => auth()->id(),
            'motor_id' => $motor->id,
            'tanggal_sewa' => $request->tanggal_sewa,
            'tanggal_kembali' => $request->tanggal_kembali,
            'total_harga' => $total_harga,
            'status' => 'ongoing',
        ]);

        $motor->update(['status' => 'rented']);

        return redirect()->route('customer.rentals.index')->with('success', 'Rental berhasil dilakukan.');
    }
}

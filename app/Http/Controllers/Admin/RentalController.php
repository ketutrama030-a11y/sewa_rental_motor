<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rental;
use App\Models\Motor;
use Illuminate\Http\Request;

class RentalController extends Controller
{
    public function index()
    {
        $rentals = Rental::with(['user', 'motor'])->latest()->paginate(10);
        return view('admin.rentals.index', compact('rentals'));
    }

    public function returnMotor(Rental $rental)
    {
        $rental->update(['status' => 'returned']);
        $rental->motor->update(['status' => 'available']);

        return redirect()->back()->with('success', 'Motor berhasil dikembalikan.');
    }
}

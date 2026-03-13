<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Motor;
use Illuminate\Http\Request;

class MotorController extends Controller
{
    public function index(Request $request)
    {
        $query = Motor::where('status', 'available');

        if ($request->has('search')) {
            $query->where('nama_motor', 'like', '%' . $request->search . '%')
                  ->orWhere('merk', 'like', '%' . $request->search . '%');
        }

        $motors = $query->paginate(9);
        return view('customer.motors.index', compact('motors'));
    }

    public function show(Motor $motor)
    {
        return view('customer.motors.show', compact('motor'));
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Motor;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMotor = Motor::count();
        $totalCustomer = User::where('role', 'customer')->count();
        $motorTersedia = Motor::where('status', 'available')->count();
        $motorDisewa = Motor::where('status', 'rented')->count();
        $totalTransaksi = Rental::count();
        
        // Simple data for chart (e.g., rentals per month)
        $rentalsPerMonth = Rental::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('admin.dashboard', compact(
            'totalMotor',
            'totalCustomer',
            'motorTersedia',
            'motorDisewa',
            'totalTransaksi',
            'rentalsPerMonth'
        ));
    }
}

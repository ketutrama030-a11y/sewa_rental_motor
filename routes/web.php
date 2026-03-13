<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\MotorController as AdminMotor;
use App\Http\Controllers\Admin\RentalController as AdminRental;
use App\Http\Controllers\Customer\MotorController as CustomerMotor;
use App\Http\Controllers\Customer\RentalController as CustomerRental;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard redirection based on role
    Route::get('/dashboard', function () {
        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        return view('customer.dashboard');
    })->name('dashboard');

    // Customer Routes
    Route::get('/motors', [CustomerMotor::class, 'index'])->name('customer.motors.index');
    Route::get('/motors/{motor}', [CustomerMotor::class, 'show'])->name('customer.motors.show');
    Route::get('/rentals', [CustomerRental::class, 'index'])->name('customer.rentals.index');
    Route::get('/rentals/history', [CustomerRental::class, 'history'])->name('customer.rentals.history');
    Route::post('/rentals', [CustomerRental::class, 'store'])->name('customer.rentals.store');

    // Admin Routes
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
        Route::resource('motors', AdminMotor::class);
        Route::get('/rentals', [AdminRental::class, 'index'])->name('rentals.index');
        Route::post('/rentals/{rental}/return', [AdminRental::class, 'returnMotor'])->name('rentals.return');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

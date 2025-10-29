<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Panel de control - Calendario
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Rutas de Citas
Route::post('/appointments', [DashboardController::class, 'store'])->name('appointments.store');
Route::put('/appointments/{appointment}', [DashboardController::class, 'update'])->name('appointments.update');
Route::delete('/appointments/{appointment}', [DashboardController::class, 'destroy'])->name('appointments.destroy');

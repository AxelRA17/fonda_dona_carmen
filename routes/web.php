<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\Admin\TableController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\AdminReservationController;

// Página de inicio pública (menú)
Route::get('/', [MenuController::class, 'index'])->name('home');

// Dashboard con redirección por rol
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

// Rutas del cliente
Route::middleware(['auth', 'role:cliente'])->prefix('reservaciones')->name('reservaciones.')->group(function () {
    Route::get('/',          [ReservationController::class, 'index'])->name('index');
    Route::get('/crear',     [ReservationController::class, 'create'])->name('create');
    Route::post('/',         [ReservationController::class, 'store'])->name('store');
    Route::get('/{id}',      [ReservationController::class, 'show'])->name('show');
    Route::patch('/{id}/cancelar', [ReservationController::class, 'cancel'])->name('cancel');
});

// Rutas del admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/reservaciones',        [AdminReservationController::class, 'index'])->name('reservaciones.index');
    Route::patch('/reservaciones/{id}', [AdminReservationController::class, 'updateStatus'])->name('reservaciones.status');

    Route::resource('mesas',    TableController::class);
    Route::resource('productos', ProductController::class);
});

require __DIR__.'/auth.php';
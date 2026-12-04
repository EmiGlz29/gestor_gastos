<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GastoController;

Route::redirect('/', '/login')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
    Route::resource('gastos', GastoController::class);
    Route::post('gastos/enviar-reporte', [GastoController::class, 'enviarReporte'])->name('gastos.reporte');
});

require __DIR__.'/settings.php';

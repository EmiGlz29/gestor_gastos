<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GastoController;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
    Route::resource('gastos', GastoController::class);
});

require __DIR__.'/settings.php';

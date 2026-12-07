<?php

use App\Http\Controllers\Admin\CollectorController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'role:admin,colocador'])->group(function () {
    Route::get('/clientes', [ClientController::class, 'index'])
        ->name('clients.index');

    Route::get('/clientes/{client}', [ClientController::class, 'show'])
        ->name('clients.show');
});

Route::middleware(['auth', 'role:colocador'])->group(function () {
    Route::get('/clientes/crear', [ClientController::class, 'create'])
        ->name('clients.create');

    Route::post('/clientes', [ClientController::class, 'store'])
        ->name('clients.store');

    Route::get('/clientes/{client}/editar', [ClientController::class, 'edit'])
        ->name('clients.edit');

    Route::put('/clientes/{client}', [ClientController::class, 'update'])
        ->name('clients.update');

    Route::patch('/clientes/{client}/desactivar', [ClientController::class, 'archive'])
        ->name('clients.archive');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/colocadores', [CollectorController::class, 'index'])
        ->name('collectors.index');
});

require __DIR__.'/auth.php';
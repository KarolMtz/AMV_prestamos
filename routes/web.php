<?php

use App\Http\Controllers\Admin\CollectorController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CapitalAssignmentController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\LoanPaymentController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'role:admin,colocador'])->group(function () {

    Route::get('/asignaciones', [
        CapitalAssignmentController::class,
        'index',
    ])->name('capital-assignments.index');

    Route::get('/prestamos', [LoanController::class, 'index'])
        ->name('loans.index');

    Route::get('/prestamos/{loan}', [LoanController::class, 'show'])
        ->whereNumber('loan')
        ->name('loans.show');

    Route::get('/clientes', [ClientController::class, 'index'])
        ->name('clients.index');

    Route::get('/clientes/{client}', [ClientController::class, 'show'])
        ->whereNumber('client')
        ->name('clients.show');
});

Route::middleware(['auth', 'role:colocador'])->group(function () {
    Route::get('/clientes/crear', [ClientController::class, 'create'])
        ->name('clients.create');

    Route::post('/clientes', [ClientController::class, 'store'])
        ->name('clients.store');

    Route::get('/clientes/{client}/editar', [ClientController::class, 'edit'])
        ->whereNumber('client')
        ->name('clients.edit');

    Route::put('/clientes/{client}', [ClientController::class, 'update'])
        ->whereNumber('client')
        ->name('clients.update');

    Route::patch('/clientes/{client}/desactivar', [ClientController::class, 'archive'])
        ->whereNumber('client')
        ->name('clients.archive');

    Route::get('/prestamos/crear', [LoanController::class, 'create'])
        ->name('loans.create');

    Route::post('/prestamos', [LoanController::class, 'store'])
        ->name('loans.store');

    Route::post('/prestamos/{loan}/pagos', [LoanPaymentController::class, 'store'])
        ->whereNumber('loan')
        ->name('loans.payments.store');

    Route::patch('/prestamos/{loan}/aprobar', [LoanController::class, 'approveByCollector'])
        ->whereNumber('loan')
        ->name('loans.approve-collector');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/colocadores', [CollectorController::class, 'index'])
        ->name('collectors.index');

    Route::get('/asignaciones/crear', [CapitalAssignmentController::class, 'create'])
        ->name('capital-assignments.create');

    Route::post('/asignaciones', [CapitalAssignmentController::class, 'store'])
        ->name('capital-assignments.store');

    Route::patch('/asignaciones/{assignment}/entregar', [
        CapitalAssignmentController::class,
        'markDelivered',
    ])->name('capital-assignments.delivered');

    Route::patch('/asignaciones/{assignment}/conciliar', [
        CapitalAssignmentController::class,
        'reconcile',
    ])->name('capital-assignments.reconcile');

    Route::get('/asignaciones', [CapitalAssignmentController::class, 'index'])
        ->name('admin.assignments.index');

    Route::patch('/prestamos/{loan}/aprobar-empresa', [LoanController::class, 'approveByCompany'])
        ->whereNumber('loan')
        ->name('loans.approve-company');
});

require __DIR__ . '/auth.php';

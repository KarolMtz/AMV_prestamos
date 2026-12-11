<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\User;
use App\Services\LoanPaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class LoanPaymentController extends Controller
{
    public function store(
        Request $request,
        Loan $loan,
        LoanPaymentService $paymentService
    ): RedirectResponse {
        Gate::authorize('view', $loan);

        $user = $request->user();

        abort_unless(
            $user instanceof User
                && $user->isCollector()
                && $user->status === 'active'
                && $user->collector_id === $loan->collector_id,
            403
        );

        $data = $request->validate([
            'monto' => ['required', 'numeric', 'decimal:0,2', 'min:0.01'],
            'fecha_pago' => ['required', 'date', 'before_or_equal:today'],
            'metodo' => ['required', 'in:efectivo,transferencia,tarjeta'],
            'referencia' => ['nullable', 'string', 'max:255'],
            'notas' => ['nullable', 'string', 'max:2000'],
        ]);

        $paymentService->register($loan, $user, $data);

        return to_route('loans.show', $loan)
            ->with('status', 'Pago registrado correctamente.');
    }
}
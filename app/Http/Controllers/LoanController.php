<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoanStoreRequest;
use App\Models\Client;
use App\Models\Loan;
use App\Models\User;
use App\Services\LoanCalculationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Loan::class);

        $user = $request->user();
        abort_unless($user instanceof User, 403);

        $loans = Loan::query()
            ->with(['client', 'collector'])
            ->when(
                $user->isCollector(),
                fn($query) => $query->where('collector_id', $user->collector_id)
            )
            ->latest('aprobado_en')
            ->paginate(15);

        return view('loans.index', compact('loans'));
    }

    public function create(
        Request $request,
        LoanCalculationService $calculation
    ): View {
        Gate::authorize('create', Loan::class);

        $user = $request->user();
        abort_unless($user instanceof User, 403);

        $collector = $user->collector;
        abort_if($collector === null, 403);

        $clients = Client::query()
            ->where('collector_id', $collector->id)
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        $rates = \App\Models\LoanRate::query()
            ->where('estatus', 'activa')
            ->whereDate('vigente_desde', '<=', today())
            ->where(function ($query) {
                $query->whereNull('vigente_hasta')
                    ->orWhereDate('vigente_hasta', '>=', today());
            })
            ->get(['quincenas', 'tasa_total_pct'])
            ->keyBy('quincenas');

        return view('loans.create', [
            'clients' => $clients,
            'availableCapital' => $calculation->availableCapital($collector),
            'rates' => $rates,
        ]);
    }

    public function store(
        LoanStoreRequest $request,
        LoanCalculationService $calculation
    ): RedirectResponse {
        Gate::authorize('create', Loan::class);

        $user = $request->user();
        abort_unless($user instanceof User, 403);

        $collector = $user->collector;
        abort_if($collector === null, 403);

        $validated = $request->validated();

        $availableCapital = (float) $calculation->availableCapital($collector);

        if ((float) $validated['capital'] > $availableCapital) {
            return back()
                ->withInput()
                ->withErrors([
                    'capital' => 'El monto excede el capital disponible.',
                ]);
        }

        $rate = $calculation->activeRate((int) $validated['quincenas']);
        abort_if($rate === null, 422, 'No existe una tasa activa para ese plazo.');

        $condition = $calculation->activeCondition($collector);
        abort_if($condition === null, 422, 'No existe una condición activa para este colocador.');

        $calculated = $calculation->calculate(
            (float) $validated['capital'],
            (int) $validated['quincenas'],
            (float) $rate->tasa_total_pct,
            (float) $condition->empresa_pct,
            (float) $condition->colocador_pct,
            $validated['primer_vencimiento']
        );

        $loan = DB::transaction(function () use (
            $request,
            $user,
            $collector,
            $validated,
            $rate,
            $condition,
            $calculated
        ) {
            $loan = Loan::create([
                'client_id' => $validated['client_id'],
                'collector_id' => $collector->id,
                'loan_rate_id' => $rate->id,
                'collector_condition_id' => $condition->id,
                'approved_by_user_id' => null,
                'capital' => $validated['capital'],
                'quincenas' => $validated['quincenas'],
                'tasa_aplicada_pct' => $rate->tasa_total_pct,
                'empresa_pct_snapshot' => $condition->empresa_pct,
                'colocador_pct_snapshot' => $condition->colocador_pct,
                'interes_total' => $calculated['interes_total'],
                'total_pagar' => $calculated['total_pagar'],
                'primer_vencimiento' => $validated['primer_vencimiento'],
                'regla_calendario' => 'cada_14_dias',
                'estatus' => Loan::STATUS_PENDING_COMPANY,
                'aprobado_en' => null,
                'notas' => $validated['notas'] ?? null,
            ]);

            $loan->installments()->createMany($calculated['installments']);

            return $loan;
        });

        return to_route('loans.show', $loan)
            ->with('status', 'Crédito enviado a la empresa para su aprobación.');
    }

    public function approveByCompany(Request $request, Loan $loan): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);
        Gate::authorize('approveByCompany', $loan);

        DB::transaction(function () use ($loan, $user): void {
            $lockedLoan = Loan::query()->lockForUpdate()->findOrFail($loan->id);
            abort_unless($lockedLoan->estatus === Loan::STATUS_PENDING_COMPANY, 422);
            $lockedLoan->update([
                'company_approved_by_user_id' => $user->id,
                'company_approved_at' => now(),
                'estatus' => Loan::STATUS_PENDING_COLLECTOR,
            ]);
        });

        return back()->with('status', 'Aprobado por la empresa; pendiente del colocador.');
    }

    public function approveByCollector(Request $request, Loan $loan): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);
        Gate::authorize('approveByCollector', $loan);

        DB::transaction(function () use ($loan, $user): void {
            $lockedLoan = Loan::query()->lockForUpdate()->findOrFail($loan->id);
            abort_unless($lockedLoan->estatus === Loan::STATUS_PENDING_COLLECTOR, 422);
            $lockedLoan->update([
                'approved_by_user_id' => $user->id,
                'aprobado_en' => now(),
                'estatus' => Loan::STATUS_ACTIVE,
            ]);
        });

        return back()->with('status', 'Crédito aprobado por el colocador y activado.');
    }

    public function show(Loan $loan): View
    {
        Gate::authorize('view', $loan);

        $loan->load([
            'client',
            'collector',
            'approvedBy',
            'installments',
            'payments.registeredBy',
            'payments.allocations.installment',
            'companyApprovedBy'
        ]);

        return view('loans.show', compact('loan'));
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CapitalAssignmentStoreRequest;
use App\Models\CapitalAssignment;
use App\Models\Collector;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CapitalAssignmentController extends Controller
{
    public function index(Request $request): View
    {

    (auth()->user()?->only('id', 'email', 'role'));

        Gate::authorize('viewAny', CapitalAssignment::class);

        $user = $request->user();

        $assignments = CapitalAssignment::query()
            ->with(['collector', 'recordedBy'])
            ->when(
                ! $user->isAdmin(),
                fn ($query) => $query->where('collector_id', $user->collector_id),
            )
            ->latest('fecha_asignacion')
            ->latest('id')
            ->paginate(15);

        return view('capital-assignments.index', compact('assignments'));
    }

    public function create(): View
    {
        Gate::authorize('create', CapitalAssignment::class);

        $collectors = Collector::where('status', 'active')
            ->orderBy('name')
            ->get();

        return view('capital-assignments.create', [
            'collectors' => $collectors,
            'movementTypes' => CapitalAssignment::movementTypes(),
        ]);
    }

    public function store(CapitalAssignmentStoreRequest $request): RedirectResponse
    {
        Gate::authorize('create', CapitalAssignment::class);

        $assignment = DB::transaction(function () use ($request) {
            return CapitalAssignment::create([
                ...$request->safe()->only([
                    'collector_id',
                    'monto',
                    'tipo_movimiento',
                    'fecha_asignacion',
                    'referencia',
                    'notas',
                ]),
                'admin_id' => $request->user()->id,
                'estatus' => CapitalAssignment::STATUS_PENDING,
            ]);
        });

        return to_route('capital-assignments.index')
            ->with('status', 'Asignación registrada correctamente.');
    }

    public function markDelivered(CapitalAssignment $assignment): RedirectResponse
    {
        Gate::authorize('updateStatus', $assignment);

        if ($assignment->estatus !== CapitalAssignment::STATUS_PENDING) {
            return back()->withErrors([
                'estatus' => 'Solo una asignación pendiente puede marcarse como entregada.',
            ]);
        }

        $assignment->update([
            'estatus' => CapitalAssignment::STATUS_DELIVERED,
        ]);

        return back()->with('status', 'La asignación fue marcada como entregada.');
    }

    public function reconcile(CapitalAssignment $assignment): RedirectResponse
    {
        Gate::authorize('updateStatus', $assignment);

        if ($assignment->estatus !== CapitalAssignment::STATUS_DELIVERED) {
            return back()->withErrors([
                'estatus' => 'Solo una asignación entregada puede conciliarse.',
            ]);
        }

        $assignment->update([
            'estatus' => CapitalAssignment::STATUS_RECONCILED,
        ]);

        return back()->with('status', 'La asignación fue conciliada.');
    }
}
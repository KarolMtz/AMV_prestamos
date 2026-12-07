<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        Gate::authorize('viewAny', Client::class);

        $clients = Client::query()
            ->with('collector')
            ->when(
                ! $user->isAdmin(),
                fn ($query) => $query->where('collector_id', $user->collector_id),
            )
            ->orderBy('name')
            ->paginate(15);

        return view('clients.index', compact('clients'));
    }

    public function create(): View
    {
        Gate::authorize('create', Client::class);

        return view('clients.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Client::class);

        $user = $request->user();
        abort_unless($user instanceof User, 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:25'],
            'address' => ['nullable', 'string', 'max:255'],
        ]);

        // El collector_id viene de la cuenta autenticada, nunca del formulario.
        $user->collector->clients()->create($validated);

        return to_route('clients.index')
            ->with('status', 'Cliente registrado correctamente.');
    }

    public function show(Client $client): View
    {
        Gate::authorize('view', $client);

        $client->load('collector');

        return view('clients.show', compact('client'));
    }

    public function edit(Client $client): View
    {
        Gate::authorize('update', $client);

        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client): RedirectResponse
    {
        Gate::authorize('update', $client);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:25'],
            'address' => ['nullable', 'string', 'max:255'],
        ]);

        // No aceptamos collector_id ni status enviados desde el navegador.
        $client->update($validated);

        return to_route('clients.show', $client)
            ->with('status', 'Cliente actualizado correctamente.');
    }

    public function archive(Client $client): RedirectResponse
    {
        Gate::authorize('update', $client);

        $client->update(['status' => 'inactive']);

        return to_route('clients.index')
            ->with('status', 'Cliente desactivado.');
    }
}
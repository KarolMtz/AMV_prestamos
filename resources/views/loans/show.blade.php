<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            Crédito #{{ $loan->id }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <p class="text-green-700">{{ session('status') }}</p>
            @endif

            <div class="rounded-lg bg-white p-6 shadow-sm">
                <dl class="grid gap-4 md:grid-cols-3">
                    <div>
                        <dt class="font-medium">Cliente</dt>
                        <dd>{{ $loan->client->name }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium">Colocador</dt>
                        <dd>{{ $loan->collector->name }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium">Estado</dt>
                        <dd>{{ ucfirst($loan->estatus) }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium">Capital</dt>
                        <dd>${{ number_format((float) $loan->capital, 2) }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium">Total a pagar</dt>
                        <dd>${{ number_format((float) $loan->total_pagar, 2) }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium">Plazo</dt>
                        <dd>{{ $loan->quincenas }} quincenas</dd>
                    </div>
                </dl>
            </div>

            @can('approveByCompany', $loan)
                <form method="POST" action="{{ route('loans.approve-company', $loan) }}"
                    class="rounded-lg bg-white p-6 shadow-sm">
                    @csrf
                    @method('PATCH')
                    <p class="mb-4">Este crédito está pendiente de aprobación de la empresa.</p>
                    <button type="submit" class="rounded bg-indigo-600 px-4 py-2 text-black">
                        Aprobar crédito como empresa
                    </button>
                </form>
            @endcan

            @can('approveByCollector', $loan)
                <form method="POST" action="{{ route('loans.approve-collector', $loan) }}"
                    class="rounded-lg bg-white p-6 shadow-sm">
                    @csrf
                    @method('PATCH')
                    <p class="mb-4">La empresa aprobó el crédito. El colocador asignado puede activarlo.</p>
                    <button type="submit" class="rounded bg-indigo-600 px-4 py-2 text-black">
                        Aprobar y activar como colocador
                    </button>
                </form>
            @endcan

            <div class="overflow-x-auto rounded-lg bg-white p-6 shadow-sm">
                <h3 class="mb-4 text-lg font-semibold">Calendario de pagos</h3>

                <table class="min-w-full">
                    <thead>
                        <tr>
                            <th class="p-3 text-left">#</th>
                            <th class="p-3 text-left">Vence</th>
                            <th class="p-3 text-left">Capital</th>
                            <th class="p-3 text-left">Interés</th>
                            <th class="p-3 text-left">Total cuota</th>
                            <th class="p-3 text-left">Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($loan->installments as $installment)
                            <tr>
                                <td class="p-3">{{ $installment->numero }}</td>
                                <td class="p-3">{{ $installment->vence_el->format('d/m/Y') }}</td>
                                <td class="p-3">${{ number_format((float) $installment->capital_programado, 2) }}
                                </td>
                                <td class="p-3">${{ number_format((float) $installment->interes_programado, 2) }}
                                </td>
                                <td class="p-3">
                                    ${{ number_format((float) $installment->capital_programado + (float) $installment->interes_programado, 2) }}
                                </td>
                                <td class="p-3">{{ ucfirst($installment->estatus) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @can('view', $loan)
                    @if (auth()->user()->isCollector() && $loan->estatus === \App\Models\Loan::STATUS_ACTIVE)
                        <form method="POST" action="{{ route('loans.payments.store', $loan) }}"
                            class="space-y-4 rounded-lg bg-white p-6 shadow-sm">
                            @csrf

                            <h3 class="text-lg font-semibold">Registrar pago</h3>

                            <div>
                                <label for="monto" class="block text-sm font-medium">Monto</label>
                                <input id="monto" name="monto" type="number" min="0.01" step="0.01" required
                                    value="{{ old('monto') }}" class="mt-1 block w-full rounded-md border-gray-300">
                                @error('monto')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="fecha_pago" class="block text-sm font-medium">Fecha del pago</label>
                                <input id="fecha_pago" name="fecha_pago" type="date" required
                                    max="{{ now()->toDateString() }}"
                                    value="{{ old('fecha_pago', now()->toDateString()) }}"
                                    class="mt-1 block w-full rounded-md border-gray-300">
                                @error('fecha_pago')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="metodo" class="block text-sm font-medium">Método</label>
                                <select id="metodo" name="metodo" required
                                    class="mt-1 block w-full rounded-md border-gray-300">
                                    <option value="">Seleccione un método</option>
                                    @foreach (['efectivo' => 'Efectivo', 'transferencia' => 'Transferencia', 'tarjeta' => 'Tarjeta'] as $value => $label)
                                        <option value="{{ $value }}" @selected(old('metodo') === $value)>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('metodo')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="referencia" class="block text-sm font-medium">Referencia</label>
                                <input id="referencia" name="referencia" maxlength="255" value="{{ old('referencia') }}"
                                    class="mt-1 block w-full rounded-md border-gray-300">
                            </div>

                            <div>
                                <label for="notas" class="block text-sm font-medium">Notas</label>
                                <textarea id="notas" name="notas" maxlength="2000" class="mt-1 block w-full rounded-md border-gray-300">{{ old('notas') }}</textarea>
                            </div>

                            <button type="submit" class="rounded bg-indigo-600 px-4 py-2 text-black">
                                Registrar pago
                            </button>
                        </form>
                    @endif
                @endcan

                <div class="rounded-lg bg-white p-6 shadow-sm">
                    <h3 class="mb-4 text-lg font-semibold">Historial de pagos</h3>

                    @forelse ($loan->payments->sortByDesc('fecha_pago') as $payment)
                        <div class="border-b py-3 last:border-0">
                            <p>
                                <strong>${{ number_format((float) $payment->monto, 2) }}</strong>
                                — {{ $payment->fecha_pago->format('d/m/Y') }}
                                — {{ ucfirst($payment->metodo) }}
                            </p>
                            <p class="text-sm text-gray-600">
                                Registró: {{ $payment->registeredBy->name }}
                                @if ($payment->referencia)
                                    · Referencia: {{ $payment->referencia }}
                                @endif
                            </p>
                        </div>
                    @empty
                        <p class="text-gray-600">Todavía no hay pagos registrados.</p>
                    @endforelse
                </div>


            </div>


        </div>
    </div>
</x-app-layout>

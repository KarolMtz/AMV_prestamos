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
                                <td class="p-3">${{ number_format((float) $installment->capital_programado, 2) }}</td>
                                <td class="p-3">${{ number_format((float) $installment->interes_programado, 2) }}</td>
                                <td class="p-3">
                                    ${{ number_format(
                                        (float) $installment->capital_programado
                                        + (float) $installment->interes_programado,
                                        2
                                    ) }}
                                </td>
                                <td class="p-3">{{ ucfirst($installment->estatus) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>

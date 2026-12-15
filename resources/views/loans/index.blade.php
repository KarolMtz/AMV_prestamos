<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Créditos</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <p class="mb-4 text-green-700">{{ session('status') }}</p>
            @endif

            @can('create', \App\Models\Loan::class)
                <a href="{{ route('loans.create') }}" class="mb-4 inline-block rounded bg-indigo-600 px-4 py-2 text-white">
                    Registrar crédito
                </a>
            @endcan

            @if ($loans->isEmpty())
                <p class="rounded bg-white p-6 text-gray-600">No hay créditos registrados.</p>
            @else
                <div class="overflow-x-auto rounded bg-white p-6">
                    <table class="min-w-full">
                        <thead>
                            <tr>
                                <th class="p-3 text-left">Cliente</th>
                                <th class="p-3 text-left">Colocador</th>
                                <th class="p-3 text-left">Capital</th>
                                <th class="p-3 text-left">Plazo</th>
                                <th class="p-3 text-left">Total</th>
                                <th class="p-3 text-left">Estado</th>
                                <th class="p-3 text-left">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($loans as $loan)
                                <tr>
                                    <td class="p-3">
                                        <a class="text-indigo-700" href="{{ route('loans.show', $loan) }}">
                                            {{ $loan->client->name }}
                                        </a>
                                    </td>
                                    <td class="p-3">{{ $loan->collector->name }}</td>
                                    <td class="p-3">${{ number_format((float) $loan->capital, 2) }}</td>
                                    <td class="p-3">{{ $loan->quincenas }} quincenas</td>
                                    <td class="p-3">${{ number_format((float) $loan->total_pagar, 2) }}</td>
                                    <td class="p-3">{{ ucfirst($loan->estatus) }}</td>
                                    <td class="p-3">
                                        <a href="{{ route('loans.show', $loan) }}"
                                            class="inline-block rounded bg-indigo-600 px-3 py-2 text-sm text-black hover:bg-indigo-700">
                                            Ver / revisar crédito
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $loans->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>

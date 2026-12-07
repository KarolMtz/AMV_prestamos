<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Clientes
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-lg bg-white shadow-sm">
                <div class="p-6">
                    @if (session('status'))
                        <p class="mb-4 text-green-700">{{ session('status') }}</p>
                    @endif

                    @can('create', \App\Models\Client::class)
                        <a href="{{ route('clients.create') }}"
                            class="mb-4 inline-block rounded bg-indigo-600 px-4 py-2 text-white">
                            Registrar cliente
                        </a>
                    @endcan

                    @if ($clients->isEmpty())
                        <p class="text-gray-600">No hay clientes para mostrar.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                    <tr>
                                        <th class="px-4 py-3 text-left">Cliente</th>
                                        <th class="px-4 py-3 text-left">Teléfono</th>
                                        <th class="px-4 py-3 text-left">Colocador</th>
                                        <th class="px-4 py-3 text-left">Estado</th>
                                        <th class="px-4 py-3 text-left">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach ($clients as $client)
                                        <tr>
                                            <td class="px-4 py-3">{{ $client->name }}</td>
                                            <td class="px-4 py-3">{{ $client->phone ?? '—' }}</td>
                                            <td class="px-4 py-3">{{ $client->collector->name }}</td>
                                            <td class="px-4 py-3">{{ $client->status }}</td>
                                            <td class="px-4 py-3">
                                                <a href="{{ route('clients.show', $client) }}"
                                                    class="text-indigo-600 hover:underline">
                                                    Ver
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            {{ $clients->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
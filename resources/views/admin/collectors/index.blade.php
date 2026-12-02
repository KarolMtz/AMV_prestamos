<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Colocadores
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-lg bg-white shadow-sm">
                <div class="p-6">
                    @forelse ($collectors as $collector)
                        <section class="mb-6 rounded-lg border border-gray-200 p-5 last:mb-0">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900">
                                        {{ $collector->name }}
                                    </h3>
                                    <p class="text-sm text-gray-600">
                                        Código: {{ $collector->code }}
                                    </p>
                                </div>

                                <span class="rounded-full bg-gray-100 px-3 py-1 text-sm text-gray-700">
                                    {{ $collector->status }}
                                </span>
                            </div>

                            <div class="mt-4">
                                <h4 class="font-medium text-gray-900">Usuarios</h4>
                                @forelse ($collector->users as $user)
                                    <p class="text-sm text-gray-700">
                                        {{ $user->name }} — {{ $user->email }}
                                    </p>
                                @empty
                                    <p class="text-sm text-gray-500">Sin usuarios asignados.</p>
                                @endforelse
                            </div>

                            <div class="mt-4">
                                <h4 class="font-medium text-gray-900">
                                    Clientes ({{ $collector->clients_count }})
                                </h4>
                                @forelse ($collector->clients as $client)
                                    <p class="text-sm text-gray-700">
                                        {{ $client->name }}
                                        @if ($client->phone)
                                            — {{ $client->phone }}
                                        @endif
                                    </p>
                                @empty
                                    <p class="text-sm text-gray-500">Sin clientes registrados.</p>
                                @endforelse
                            </div>
                        </section>
                    @empty
                        <p class="text-gray-600">No hay colocadores registrados.</p>
                    @endforelse

                    <div class="mt-6">
                        {{ $collectors->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
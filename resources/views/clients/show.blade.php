<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Detalle del cliente</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-lg bg-white p-6 shadow-sm">
                @if (session('status'))
                    <p class="mb-4 text-green-700">{{ session('status') }}</p>
                @endif

                <dl class="space-y-3">
                    <div><dt class="font-semibold">Nombre</dt><dd>{{ $client->name }}</dd></div>
                    <div><dt class="font-semibold">Teléfono</dt><dd>{{ $client->phone ?? '—' }}</dd></div>
                    <div><dt class="font-semibold">Dirección</dt><dd>{{ $client->address ?? '—' }}</dd></div>
                    <div><dt class="font-semibold">Colocador</dt><dd>{{ $client->collector->name }}</dd></div>
                    <div><dt class="font-semibold">Estado</dt><dd>{{ $client->status }}</dd></div>
                </dl>

                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('clients.index') }}" class="rounded border px-4 py-2">Volver</a>

                    @can('update', $client)
                        <a href="{{ route('clients.edit', $client) }}"
                           class="rounded bg-indigo-600 px-4 py-2 text-white">Editar</a>

                        @if ($client->status === 'active')
                            <form method="POST" action="{{ route('clients.archive', $client) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                    class="rounded bg-red-700 px-4 py-2 text-white"
                                    onclick="return confirm('¿Desactivar este cliente?')">
                                    Desactivar
                                </button>
                            </form>
                        @endif
                    @endcan
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
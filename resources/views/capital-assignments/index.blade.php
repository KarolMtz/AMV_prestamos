<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            Asignaciones de capital
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-lg bg-white p-6 shadow-sm">
                @if (session('status'))
                    <p class="mb-4 text-green-700">{{ session('status') }}</p>
                @endif

                @can('create', \App\Models\CapitalAssignment::class)
                    <a href="{{ route('capital-assignments.create') }}"
                       class="mb-4 inline-block rounded bg-indigo-600 px-4 py-2 text-white">
                        Registrar asignación
                    </a>
                @endcan

                @error('estatus')
                    <p class="mb-4 text-red-600">{{ $message }}</p>
                @enderror

                @if ($assignments->isEmpty())
                    <p class="text-gray-600">No hay asignaciones registradas.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th class="px-4 py-3 text-left">Colocador</th>
                                    <th class="px-4 py-3 text-left">Monto</th>
                                    <th class="px-4 py-3 text-left">Tipo</th>
                                    <th class="px-4 py-3 text-left">Fecha</th>
                                    <th class="px-4 py-3 text-left">Referencia</th>
                                    <th class="px-4 py-3 text-left">Estado</th>
                                    @can('create', \App\Models\CapitalAssignment::class)
                                        <th class="px-4 py-3 text-left">Acciones</th>
                                    @endcan
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach ($assignments as $assignment)
                                    <tr>
                                        <td class="px-4 py-3">{{ $assignment->collector->name }}</td>
                                        <td class="px-4 py-3">
                                            ${{ number_format((float) $assignment->monto, 2) }}
                                        </td>
                                        <td class="px-4 py-3">{{ $assignment->tipo_movimiento }}</td>
                                        <td class="px-4 py-3">
                                            {{ $assignment->fecha_asignacion->format('d/m/Y') }}
                                        </td>
                                        <td class="px-4 py-3">{{ $assignment->referencia ?? '—' }}</td>
                                        <td class="px-4 py-3">{{ ucfirst($assignment->estatus) }}</td>

                                        @can('updateStatus', $assignment)
                                            <td class="px-4 py-3">
                                                @if ($assignment->estatus === 'pendiente')
                                                    <form method="POST"
                                                          action="{{ route('capital-assignments.delivered', $assignment) }}">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button class="text-indigo-700">
                                                            Marcar entregada
                                                        </button>
                                                    </form>
                                                @elseif ($assignment->estatus === 'entregado')
                                                    <form method="POST"
                                                          action="{{ route('capital-assignments.reconcile', $assignment) }}">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button class="text-green-700">
                                                            Conciliar
                                                        </button>
                                                    </form>
                                                @endif
                                            </td>
                                        @endcan
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $assignments->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
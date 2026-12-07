<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            Registrar asignación de capital
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <form method="POST"
                  action="{{ route('capital-assignments.store') }}"
                  class="rounded-lg bg-white p-6 shadow-sm space-y-5">
                @csrf

                <div>
                    <label for="collector_id" class="block font-medium text-sm text-gray-700">
                        Colocador
                    </label>
                    <select id="collector_id" name="collector_id" required
                            class="mt-1 block w-full rounded-md border-gray-300">
                        <option value="">Seleccione un colocador</option>
                        @foreach ($collectors as $collector)
                            <option value="{{ $collector->id }}"
                                @selected(old('collector_id') == $collector->id)>
                                {{ $collector->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('collector_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="monto" class="block font-medium text-sm text-gray-700">
                        Monto
                    </label>
                    <input id="monto" name="monto" type="number"
                           step="0.01" min="0.01" required
                           value="{{ old('monto') }}"
                           class="mt-1 block w-full rounded-md border-gray-300">
                    @error('monto')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="tipo_movimiento" class="block font-medium text-sm text-gray-700">
                        Tipo de movimiento
                    </label>
                    <select id="tipo_movimiento" name="tipo_movimiento" required
                            class="mt-1 block w-full rounded-md border-gray-300">
                        @foreach ($movementTypes as $value => $label)
                            <option value="{{ $value }}"
                                @selected(old('tipo_movimiento') === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('tipo_movimiento')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="fecha_asignacion" class="block font-medium text-sm text-gray-700">
                        Fecha de asignación
                    </label>
                    <input id="fecha_asignacion" name="fecha_asignacion" type="date"
                           required
                           value="{{ old('fecha_asignacion', now()->toDateString()) }}"
                           class="mt-1 block w-full rounded-md border-gray-300">
                    @error('fecha_asignacion')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="referencia" class="block font-medium text-sm text-gray-700">
                        Referencia
                    </label>
                    <input id="referencia" name="referencia" type="text" maxlength="255"
                           value="{{ old('referencia') }}"
                           class="mt-1 block w-full rounded-md border-gray-300">
                    @error('referencia')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="notas" class="block font-medium text-sm text-gray-700">
                        Notas
                    </label>
                    <textarea id="notas" name="notas" maxlength="2000" rows="4"
                              class="mt-1 block w-full rounded-md border-gray-300">{{ old('notas') }}</textarea>
                    @error('notas')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex gap-3">
                    <button type="submit"
                            class="rounded bg-indigo-600 px-4 py-2 text-white">
                        Registrar asignación
                    </button>
                    <a href="{{ route('capital-assignments.index') }}"
                       class="rounded border px-4 py-2">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
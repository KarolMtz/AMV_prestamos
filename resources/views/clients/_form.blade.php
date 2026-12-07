<div class="space-y-4">
    <div>
        <label for="name" class="block font-medium text-sm text-gray-700">Nombre *</label>
        <input id="name" name="name" type="text" required maxlength="255"
            value="{{ old('name', $client->name ?? '') }}"
            class="mt-1 block w-full rounded-md border-gray-300">
        @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="phone" class="block font-medium text-sm text-gray-700">Teléfono</label>
        <input id="phone" name="phone" type="text" maxlength="25"
            value="{{ old('phone', $client->phone ?? '') }}"
            class="mt-1 block w-full rounded-md border-gray-300">
        @error('phone') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="address" class="block font-medium text-sm text-gray-700">Dirección</label>
        <input id="address" name="address" type="text" maxlength="255"
            value="{{ old('address', $client->address ?? '') }}"
            class="mt-1 block w-full rounded-md border-gray-300">
        @error('address') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="flex gap-3">
        <button type="submit" class="rounded bg-indigo-600 px-4 py-2 text-white">
            {{ $submitLabel }}
        </button>
        <a href="{{ route('clients.index') }}" class="rounded border px-4 py-2">
            Cancelar
        </a>
    </div>
</div>
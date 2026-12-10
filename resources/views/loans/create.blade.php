<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Registrar crédito</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('loans.store') }}" class="space-y-5 rounded-lg bg-white p-6 shadow-sm">
                @csrf

                <p class="text-sm text-gray-600">
                    Capital disponible:
                    <strong>${{ number_format((float) $availableCapital, 2) }}</strong>
                </p>

                <div>
                    <label for="client_id" class="block text-sm font-medium text-gray-700">
                        Cliente
                    </label>
                    <select id="client_id" name="client_id" required
                        class="mt-1 block w-full rounded-md border-gray-300">
                        <option value="">Seleccione un cliente</option>
                        @foreach ($clients as $client)
                            <option value="{{ $client->id }}" @selected(old('client_id') == $client->id)>
                                {{ $client->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('client_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="capital" class="block text-sm font-medium text-gray-700">
                        Capital
                    </label>
                    <input id="capital" name="capital" type="number" step="0.01" min="0.01"
                        max="{{ $availableCapital }}" required value="{{ old('capital') }}"
                        class="mt-1 block w-full rounded-md border-gray-300">
                    @error('capital')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="quincenas" class="block text-sm font-medium text-gray-700">
                        Plazo en quincenas
                    </label>

                    <select id="quincenas" name="quincenas" required
                        class="mt-1 block w-full rounded-md border-gray-300">
                        <option value="">Seleccione un plazo</option>
                        @foreach ([8, 10, 12, 14, 16, 18, 20] as $quincena)
                            <option value="{{ $quincena }}" @selected((int) old('quincenas') === $quincena)>
                                {{ $quincena }} quincenas
                            </option>
                        @endforeach
                    </select>

                    @error('quincenas')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="rounded bg-gray-50 p-4">
                    <p>Tasa: <strong id="preview-rate">—</strong></p>
                    <p>Interés total: <strong id="preview-interest">—</strong></p>
                    <p>Total a pagar: <strong id="preview-total">—</strong></p>
                    <p>Cuota aproximada: <strong id="preview-installment">—</strong></p>
                </div>


                <div>
                    <label for="primer_vencimiento" class="block text-sm font-medium text-gray-700">
                        Primer vencimiento
                    </label>
                    <input id="primer_vencimiento" name="primer_vencimiento" type="date" required
                        value="{{ old('primer_vencimiento', now()->addDays(14)->toDateString()) }}"
                        class="mt-1 block w-full rounded-md border-gray-300">
                    @error('primer_vencimiento')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="notas" class="block text-sm font-medium text-gray-700">
                        Notas
                    </label>
                    <textarea id="notas" name="notas" maxlength="2000" class="mt-1 block w-full rounded-md border-gray-300">{{ old('notas') }}</textarea>
                    @error('notas')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="rounded bg-indigo-600 px-4 py-2 text-white">
                        Registrar y aprobar crédito
                    </button>
                    <a href="{{ route('loans.index') }}" class="rounded border px-4 py-2">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        const loanRates = @json($rates->map(fn($rate) => (float) $rate->tasa_total_pct));

        const capitalInput = document.getElementById('capital');
        const termInput = document.getElementById('quincenas');

        const formatMoney = (value) => new Intl.NumberFormat('es-MX', {
            style: 'currency',
            currency: 'MXN'
        }).format(value);

        function updateLoanPreview() {
            const capital = Number(capitalInput.value);
            const term = Number(termInput.value);
            const rate = loanRates[term];

            document.getElementById('preview-rate').textContent =
                rate === undefined ? 'No disponible para este plazo' : `${rate}%`;

            if (!capital || !term || rate === undefined) {
                document.getElementById('preview-interest').textContent = '—';
                document.getElementById('preview-total').textContent = '—';
                document.getElementById('preview-installment').textContent = '—';
                return;
            }

            const interest = Math.round(capital * rate) / 100;
            const total = capital + interest;

            document.getElementById('preview-interest').textContent = formatMoney(interest);
            document.getElementById('preview-total').textContent = formatMoney(total);
            document.getElementById('preview-installment').textContent =
                formatMoney(total / term);
        }

        capitalInput.addEventListener('input', updateLoanPreview);
        termInput.addEventListener('input', updateLoanPreview);
        updateLoanPreview();
    </script>

</x-app-layout>

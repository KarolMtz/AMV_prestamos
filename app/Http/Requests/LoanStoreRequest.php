<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LoanStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isCollector()
            && $this->user()->status === 'active'
            && $this->user()->collector_id !== null;
    }

    public function rules(): array
    {
        return [
            'client_id' => [
                'required',
                'integer',
                Rule::exists('clients', 'id')->where(
                    fn ($query) => $query
                        ->where('collector_id', $this->user()->collector_id)
                        ->where('status', 'active')
                ),
            ],
            'capital' => ['required', 'numeric', 'decimal:0,2', 'min:0.01'],
            'quincenas' => ['required', 'integer', 'in:8,10,12,14,16,18,20'],
            'primer_vencimiento' => ['required', 'date', 'after_or_equal:today'],
            'notas' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'client_id.exists' => 'Selecciona un cliente activo asignado a tu colocador.',
        ];
    }
}
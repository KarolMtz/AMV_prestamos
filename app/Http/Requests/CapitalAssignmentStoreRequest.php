<?php

namespace App\Http\Requests;

use App\Models\CapitalAssignment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CapitalAssignmentStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'collector_id' => ['required', 'integer', 'exists:collectors,id'],
            'monto' => ['required', 'numeric', 'decimal:0,2', 'gt:0', 'max:99999999.99'],
            'tipo_movimiento' => [
                'required',
                Rule::in(array_keys(CapitalAssignment::movementTypes())),
            ],
            'fecha_asignacion' => ['required', 'date'],
            'referencia' => ['nullable', 'string', 'max:255'],
            'notas' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'monto.gt' => 'El monto debe ser mayor que cero.',
            'collector_id.exists' => 'El colocador seleccionado no existe.',
        ];
    }
}
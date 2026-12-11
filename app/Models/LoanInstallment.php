<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LoanInstallment extends Model
{
    public const STATUS_PENDING = 'pendiente';
    public const STATUS_PAID = 'pagada';
    public const STATUS_OVERDUE = 'atrasada';

    protected $fillable = [
        'loan_id',
        'numero',
        'vence_el',
        'capital_programado',
        'interes_programado',
        'interes_empresa_programado',
        'comision_colocador_programada',
        'capital_pagado',
        'interes_pagado',
        'pagada_en',
        'estatus',
    ];

    protected function casts(): array
    {
        return [
            'capital_programado' => 'decimal:2',
            'interes_programado' => 'decimal:2',
            'interes_empresa_programado' => 'decimal:2',
            'comision_colocador_programada' => 'decimal:2',
            'capital_pagado' => 'decimal:2',
            'interes_pagado' => 'decimal:2',
            'vence_el' => 'date',
            'pagada_en' => 'datetime',
        ];
    }

    public function payments(): HasMany
    {
        return $this->hasMany(
            LoanPaymentAllocation::class,
            'loan_installment_id'
        );
    }

    public function getSaldoPendienteAttribute(): string
    {
        $capital = (float) $this->capital_programado
            - (float) $this->capital_pagado;

        $interest = (float) $this->interes_programado
            - (float) $this->interes_pagado;

        return number_format(max(0, $capital + $interest), 2, '.', '');
    }

    public function loan(): BelongsTo
    {
        return $this->belongsTo(Loan::class);
    }
}

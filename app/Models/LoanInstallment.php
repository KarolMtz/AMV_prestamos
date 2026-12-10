<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
        'estatus',
    ];

    protected function casts(): array
    {
        return [
            'capital_programado' => 'decimal:2',
            'interes_programado' => 'decimal:2',
            'interes_empresa_programado' => 'decimal:2',
            'comision_colocador_programada' => 'decimal:2',
            'vence_el' => 'date',
        ];
    }

    public function loan(): BelongsTo
    {
        return $this->belongsTo(Loan::class);
    }
}
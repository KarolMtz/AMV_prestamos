<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Loan extends Model
{
    public const STATUS_ACTIVE = 'activo';
    public const STATUS_PENDING_COMPANY = 'pendiente_empresa';
    public const STATUS_PENDING_COLLECTOR = 'pendiente_colocador';
    public const STATUS_COMPLETED = 'liquidado';
    public const STATUS_CANCELLED = 'cancelado';

    protected $fillable = [
        'client_id',
        'collector_id',
        'loan_rate_id',
        'collector_condition_id',
        'approved_by_user_id',
        'capital',
        'quincenas',
        'tasa_aplicada_pct',
        'empresa_pct_snapshot',
        'colocador_pct_snapshot',
        'interes_total',
        'total_pagar',
        'primer_vencimiento',
        'regla_calendario',
        'estatus',
        'aprobado_en',
        'notas',
    ];

    protected function casts(): array
    {
        return [
            'capital' => 'decimal:2',
            'tasa_aplicada_pct' => 'decimal:2',
            'empresa_pct_snapshot' => 'decimal:2',
            'colocador_pct_snapshot' => 'decimal:2',
            'interes_total' => 'decimal:2',
            'total_pagar' => 'decimal:2',
            'primer_vencimiento' => 'date',
            'aprobado_en' => 'datetime',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function collector(): BelongsTo
    {
        return $this->belongsTo(Collector::class);
    }

    public function loanRate(): BelongsTo
    {
        return $this->belongsTo(LoanRate::class);
    }

    public function collectorCondition(): BelongsTo
    {
        return $this->belongsTo(CollectorCondition::class);
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by_user_id');
    }

    public function installments(): HasMany
    {
        return $this->hasMany(LoanInstallment::class)->orderBy('numero');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(LoanPayment::class);
    }

    public function companyApprovedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'company_approved_by_user_id');
    }
}

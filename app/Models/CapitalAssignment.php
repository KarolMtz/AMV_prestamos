<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CapitalAssignment extends Model
{
    public const STATUS_PENDING = 'pendiente';
    public const STATUS_DELIVERED = 'entregado';
    public const STATUS_RECONCILED = 'conciliado';

    public const MOVEMENT_CASH = 'efectivo';
    public const MOVEMENT_TRANSFER = 'transferencia';
    public const MOVEMENT_ADJUSTMENT = 'ajuste';

    protected $fillable = [
        'collector_id',
        'admin_id',
        'monto',
        'tipo_movimiento',
        'fecha_asignacion',
        'referencia',
        'notas',
        'estatus',
    ];

    protected function casts(): array
    {
        return [
            'monto' => 'decimal:2',
            'fecha_asignacion' => 'date',
        ];
    }

    public static function movementTypes(): array
    {
        return [
            self::MOVEMENT_CASH => 'Efectivo',
            self::MOVEMENT_TRANSFER => 'Transferencia',
            self::MOVEMENT_ADJUSTMENT => 'Ajuste',
        ];
    }

    public static function statuses(): array
    {
        return [
            self::STATUS_PENDING => 'Pendiente',
            self::STATUS_DELIVERED => 'Entregado',
            self::STATUS_RECONCILED => 'Conciliado',
        ];
    }

    public function collector(): BelongsTo
    {
        return $this->belongsTo(Collector::class);
    }

    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
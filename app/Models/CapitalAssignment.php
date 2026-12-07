<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CapitalAssignment extends Model
{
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
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CollectorCondition extends Model
{
    protected $fillable = [
        'collector_id',
        'empresa_pct',
        'colocador_pct',
        'vigente_desde',
        'vigente_hasta',
        'estatus',
    ];

    protected function casts(): array
    {
        return [
            'empresa_pct' => 'decimal:2',
            'colocador_pct' => 'decimal:2',
            'vigente_desde' => 'date',
            'vigente_hasta' => 'date',
        ];
    }

    public function collector(): BelongsTo
    {
        return $this->belongsTo(Collector::class);
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }
}
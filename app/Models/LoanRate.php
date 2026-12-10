<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LoanRate extends Model
{
    protected $fillable = [
        'quincenas',
        'tasa_total_pct',
        'vigente_desde',
        'vigente_hasta',
        'estatus',
    ];

    protected function casts(): array
    {
        return [
            'tasa_total_pct' => 'decimal:2',
            'vigente_desde' => 'date',
            'vigente_hasta' => 'date',
        ];
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }
}
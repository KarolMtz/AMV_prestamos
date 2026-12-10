<?php

namespace App\Models;

use Database\Factories\ClientFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    /** @use HasFactory<ClientFactory> */
    use HasFactory;

    public function collector(): BelongsTo
    {
        return $this->belongsTo(Collector::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    protected $fillable = [
        'collector_id',
        'name',
        'phone',
        'address',
        'status'
    ];
}

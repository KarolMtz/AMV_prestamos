<?php

namespace App\Models;

use Database\Factories\CollectorFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Collector extends Model
{
    /** @use HasFactory<CollectorFactory> */
    use HasFactory;

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function clients(): HasMany
    {
        return $this->hasMany(Client::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function capitalAssignments(): HasMany
    {
        return $this->hasMany(CapitalAssignment::class);
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    public function conditions(): HasMany
    {
        return $this->hasMany(CollectorCondition::class);
    }

    protected $fillable = [
        'code',
        'name',
        'phone',
        'address',
        'status'
    ];
}

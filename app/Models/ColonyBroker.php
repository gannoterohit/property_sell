<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ColonyBroker extends Model
{
    use HasFactory;

    protected $table = 'colony_brokers';

    protected $fillable = [
        'colony_id',
        'broker_id',
        'status',
        'designation',
        'commission_note',
    ];

    public function colony(): BelongsTo
    {
        return $this->belongsTo(Colony::class, 'colony_id');
    }

    public function broker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'broker_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}

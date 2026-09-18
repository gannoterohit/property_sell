<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ColonyEnquiry extends Model
{
    use HasFactory;

    protected $fillable = [
        'colony_id',
        'broker_id',
        'user_id',
        'name',
        'phone',
        'email',
        'intent',
        'preferred_unit',
        'message',
        'status',
        'source',
        'notes',
        'ip_address',
        'user_agent',
    ];

    public function colony(): BelongsTo
    {
        return $this->belongsTo(Colony::class);
    }

    public function broker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'broker_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

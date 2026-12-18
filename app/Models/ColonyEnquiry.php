<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ColonyEnquiry extends Model
{
    use HasFactory;

    public const LEAD_STATUSES = ['new', 'contacted', 'site_visit_scheduled', 'converted', 'lost'];

    protected $fillable = [
        'colony_id',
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

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeForCanonicalStatus(Builder $query, string $status): Builder
    {
        $storedValues = match ($status) {
            'contacted' => ['contacted', 'interested'],
            'site_visit_scheduled' => ['site_visit_scheduled', 'visit_scheduled'],
            default => [$status],
        };

        return $query->whereIn($this->qualifyColumn('status'), $storedValues);
    }

    public function getStatusAttribute($value): string
    {
        return match ($value) {
            'interested' => 'contacted',
            'visit_scheduled' => 'site_visit_scheduled',
            default => $value ?: 'new',
        };
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CookieEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'cookie_category_id',
        'name',
        'provider',
        'purpose',
        'duration',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(CookieCategory::class, 'cookie_category_id');
    }

    protected static function booted(): void
    {
        static::saved(fn () => CookieCategory::clearCache());
        static::deleted(fn () => CookieCategory::clearCache());
    }
}

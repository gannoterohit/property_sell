<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class PropertyMainCategory extends Model
{
    use HasFactory;

    protected $table = 'property_main_categories';

    protected $fillable = [
        'key',
        'label',
        'subtitle',
        'icon',
        'group_type',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function propertyTypes()
    {
        return $this->hasMany(PropertyType::class, 'main_category', 'key');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public static function cachedActive()
    {
        if (!Schema::hasTable('property_main_categories')) {
            return collect();
        }

        return Cache::remember('property-main-categories.active', 3600, function () {
            return self::active()->orderBy('sort_order')->orderBy('id')->get();
        });
    }

    public static function clearCaches(): void
    {
        Cache::forget('property-main-categories.active');
        foreach (['property-types.active', 'property-types.active.all', 'property-types.active.rent', 'property-types.active.r1s1', 'property-types.active.r1s0', 'property-types.active.r0s1', 'property-types.active.r0s0'] as $k) {
            Cache::forget($k);
        }
    }

    protected static function booted(): void
    {
        static::saved(fn () => self::clearCaches());
        static::deleted(fn () => self::clearCaches());
    }
}

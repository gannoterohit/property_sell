<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class PropertyType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'group_type',
        'module_scope',
        'main_category',
        'image',
        'status',
    ];

    protected $appends = [
        'image_url',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function categories()
    {
        return $this->hasMany(PropertyCategory::class, 'property_type_id');
    }

    public function rooms()
    {
        return $this->hasMany(Room::class, 'property_type_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    /**
     * Dynamically filters property types strictly by DB `module_scope`
     * ('rent', 'sell', 'both') against enabled platform modules.
     */
    public function scopeForCurrentModules($query)
    {
        $rentEnabled = Setting::isRentEnabled();
        $sellEnabled = Setting::isSellEnabled();

        if ($rentEnabled && $sellEnabled) {
            return $query;
        }
        if ($rentEnabled) {
            return $query->whereIn('module_scope', ['rent', 'both']);
        }
        if ($sellEnabled) {
            return $query->whereIn('module_scope', ['sell', 'both']);
        }

        return $query->whereRaw('1 = 0');
    }

    public function isSellOnly(): bool
    {
        return $this->module_scope === 'sell';
    }

    public function groupLabel(): string
    {
        return match ($this->group_type) {
            'residential' => 'Residential',
            'commercial' => 'Commercial',
            'land' => 'Land / Plot',
            default => ucfirst((string) ($this->group_type ?: 'Other')),
        };
    }

    public function moduleScopeLabel(): string
    {
        return match ($this->module_scope) {
            'rent' => 'Rent Only',
            'sell' => 'Sell Only',
            'both' => 'Rent & Sell',
            default => ucfirst((string) ($this->module_scope ?: 'Rent')),
        };
    }

    public function getImageUrlAttribute(): ?string
    {
        if (!empty($this->image)) {
            if (preg_match('/^https?:\/\//i', $this->image)) {
                return $this->image;
            }

            $path = ltrim($this->image, '/');
            if (str_starts_with($path, 'storage/')) {
                $path = substr($path, strlen('storage/'));
            }

            if (Storage::disk('public')->exists($path)) {
                return asset('storage/' . $path);
            }
        }

        $legacyPath = "categories/{$this->slug}.jpg";
        if (Storage::disk('public')->exists($legacyPath)) {
            return asset('storage/' . $legacyPath);
        }

        return null;
    }

    /**
     * Single source of truth for the 4 user-facing main category cards.
     * Underlying active property types are pulled dynamically from the DB.
     */
    public static function mainCategoryMeta(): array
    {
        $rows = PropertyMainCategory::cachedActive();
        $meta = [];

        foreach ($rows as $row) {
            $meta[$row->key] = [
                'label' => $row->label,
                'subtitle' => $row->subtitle ?? '',
                'icon' => $row->icon ?: 'fa-house',
                'group_type' => $row->group_type ?: 'residential',
            ];
        }

        return $meta;
    }

    public static function groupedForCurrentModules($types = null): array
    {
        $collection = $types ?? self::cachedActive();
        $meta = self::mainCategoryMeta();
        $result = [];

        foreach ($meta as $key => $info) {
            $items = $collection->where('main_category', $key)->values();
            if ($items->isNotEmpty()) {
                $result[$key] = array_merge($info, [
                    'key' => $key,
                    'types' => $items,
                ]);
            }
        }

        return $result;
    }

    public static function cachedActive()
    {
        $rentEnabled = Setting::isRentEnabled();
        $sellEnabled = Setting::isSellEnabled();
        $cacheKey = 'property-types.active.' . ($rentEnabled ? 'r1' : 'r0') . ($sellEnabled ? 's1' : 's0');

        return Cache::remember($cacheKey, 3600, function () {
            return self::active()->forCurrentModules()->orderBy('id')->get(['id', 'name', 'slug', 'group_type', 'module_scope', 'main_category', 'image']);
        });
    }

    protected static function booted(): void
    {
        $forgetAll = function () {
            foreach (['property-types.active', 'property-types.active.all', 'property-types.active.rent', 'property-types.active.r1s1', 'property-types.active.r1s0', 'property-types.active.r0s1', 'property-types.active.r0s0'] as $k) {
                Cache::forget($k);
            }
        };
        static::saved($forgetAll);
        static::deleted($forgetAll);
    }
}

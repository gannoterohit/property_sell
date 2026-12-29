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

    public function scopeActive($query)
    {
        return $query->where('status', true);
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

    public static function cachedActive()
    {
        return Cache::remember('property-types.active', 3600, function () {
            return self::active()->orderBy('name')->get(['id', 'name', 'slug', 'image']);
        });
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('property-types.active'));
        static::deleted(fn () => Cache::forget('property-types.active'));
    }
}

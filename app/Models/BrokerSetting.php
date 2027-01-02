<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class BrokerSetting extends Model
{
    public const CACHE_KEY = 'broker_settings.all';
    public const CACHE_TTL = 3600;

    protected $fillable = [
        'key',
        'value',
        'type',
        'group',
        'description',
    ];

    protected static function booted()
    {
        static::saved(fn () => self::clearCache());
        static::deleted(fn () => self::clearCache());
    }

    public static function get($key, $default = null)
    {
        try {
            $settings = Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
                return static::all(['key', 'value'])->mapWithKeys(fn ($setting) => [
                    $setting->key => $setting->value,
                ])->toArray();
            });
            return $settings[$key] ?? $default;
        } catch (\Throwable) {
            return $default;
        }
    }

    public static function set($key, $value)
    {
        $setting = static::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
        self::clearCache();
        return $setting;
    }

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
        app(\App\Services\CacheMaintenanceService::class)->invalidatePublicContentCaches();
    }

    public static function isEnabled(string $key, bool $default = true): bool
    {
        $value = static::get($key, $default ? '1' : '0');
        if (is_bool($value)) return $value;
        if (is_int($value)) return $value === 1;
        if (is_string($value)) {
            $normalized = strtolower(trim($value));
            if (in_array($normalized, ['1', 'true', 'yes', 'on'], true)) return true;
            if (in_array($normalized, ['0', 'false', 'no', 'off'], true)) return false;
        }
        return filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? (bool) $value;
    }
}

<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Cache;

trait ClearsSitemapCache
{
    protected static function bootClearsSitemapCache(): void
    {
        $clear = static function (): void {
            Cache::forget('site.sitemap.xml');
        };

        static::saved($clear);
        static::deleted($clear);

        if (method_exists(static::class, 'restored')) {
            static::restored($clear);
        }
    }
}

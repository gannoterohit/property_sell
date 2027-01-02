<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CacheMaintenanceService
{
    public function invalidatePublicContentCaches(): void
    {
        Cache::forget(\App\Models\Setting::CACHE_KEY);
        Cache::forget(\App\Models\BrokerSetting::CACHE_KEY);

        $exactKeys = [
            'property-types.active',
            'active_property_type_ids',
            'public_property_category_ids',
            'active_room_type_option_ids',
            'active_furnishing_option_ids',
            'active_tenant_option_ids',
            'cms.published_slugs',
            'site.sitemap.xml',
            'home.latest_blogs',
            'home.home_features',
            'home.testimonials',
            'home.hero_room',
            'home.popular_localities',
            'api.home_feed',
            'api.general.settings',
        ];

        foreach ($exactKeys as $key) {
            Cache::forget($key);
        }

        $prefixes = [
            'home.',
            'rooms.filter-stats:',
            'locality_suggest_',
            'api.home_feed.',
            'cms.published_slugs',
            'site.sitemap',
            'admin_today_snapshot',
        ];

        if (config('cache.default') === 'database'
            && Schema::hasTable(config('cache.stores.database.table', 'cache'))) {
            $table = config('cache.stores.database.table', 'cache');

            DB::table($table)
                ->where(function ($query) use ($prefixes) {
                    foreach ($prefixes as $prefix) {
                        $query->orWhere('key', 'like', '%' . $prefix . '%');
                    }
                })
                ->delete();
        }
    }

    public function clearAllApplicationCaches(): void
    {
        foreach (['cache:clear', 'view:clear', 'route:clear', 'config:clear'] as $command) {
            $exitCode = \Illuminate\Support\Facades\Artisan::call($command);

            if ($exitCode !== 0) {
                throw new \RuntimeException("Failed to run {$command} while clearing application caches.");
            }
        }
    }
}

<?php

namespace App\Services;

use App\Models\City;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Cache;

class CityOperations
{
    public static function resolve(?string $requestedCity, ?string $sessionCity = null): array
    {
        $detectedName = trim((string) ($requestedCity ?: $sessionCity));

        // FIX BUG-SEARCH-01: Support explicit "All Cities" / Pan-India browsing
        if (in_array(strtolower($detectedName), ['all', 'all cities', 'all-cities', 'all_cities', 'pan-india', 'any'], true)) {
            return [
                'detectedCityName' => 'All Cities',
                'activeCityName'   => null,
                'defaultCityName'  => 'All Cities',
                'isFallback'       => false,
                'launchingSoonCityName' => null,
            ];
        }

        if (!Schema::hasTable('cities')) {
            return [
                'detectedCityName' => $detectedName,
                'activeCityName' => $detectedName ?: null,
                'defaultCityName' => 'Bhopal',
                'isFallback' => false,
                'launchingSoonCityName' => null,
            ];
        }

        $defaultCity = City::defaultCity();
        $detectedCity = City::findByName($detectedName);

        if ($detectedName !== '' && $detectedCity?->is_active) {
            return [
                'detectedCityName' => $detectedCity->name,
                'activeCityName' => $detectedCity->name,
                'defaultCityName' => $defaultCity?->name,
                'isFallback' => false,
                'launchingSoonCityName' => null,
            ];
        }

        $fallbackName = $defaultCity?->name ?: $detectedName;

        return [
            'detectedCityName' => $detectedName,
            'activeCityName' => $fallbackName,
            'defaultCityName' => $defaultCity?->name,
            'isFallback' => $detectedName !== '' && $fallbackName !== '' && strcasecmp($detectedName, $fallbackName) !== 0,
            'launchingSoonCityName' => $detectedName !== '' ? ($detectedCity?->name ?: $detectedName) : null,
        ];
    }

    public static function applyRoomCity(Builder $query, array $cityContext): Builder
    {
        if (!empty($cityContext['activeCityName']) && strcasecmp($cityContext['activeCityName'], 'All Cities') !== 0) {
            $query->where('city', 'like', '%' . $cityContext['activeCityName'] . '%');
        }

        return $query;
    }

    public static function selectorCities()
    {
        if (!Schema::hasTable('cities')) {
            return collect();
        }

        return Cache::remember('cities.selector.active', 3600, function () {
            return City::where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get();
        });
    }

    public static function getPopularLocalities(?string $cityName = null, int $limit = 8): array
    {
        $cityName = trim((string) $cityName);
        $cacheKey = 'popular_localities_' . ($cityName !== '' ? strtolower($cityName) : 'all');

        return Cache::remember($cacheKey, 1800, function () use ($cityName, $limit) {
            $query = \App\Models\Room::publicVisible()->whereNotNull('landmarks');
            if ($cityName !== '') {
                $query->where('city', 'like', '%' . $cityName . '%');
            }

            $rawLandmarks = $query->pluck('landmarks');
            $counts = [];

            foreach ($rawLandmarks as $list) {
                if (is_array($list)) {
                    foreach ($list as $item) {
                        $clean = trim((string) $item);
                        if ($clean !== '' && strlen($clean) >= 3 && strlen($clean) <= 35) {
                            $counts[$clean] = ($counts[$clean] ?? 0) + 1;
                        }
                    }
                }
            }

            arsort($counts);
            return array_slice(array_keys($counts), 0, $limit);
        });
    }
}

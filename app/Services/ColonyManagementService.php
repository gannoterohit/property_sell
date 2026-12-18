<?php

namespace App\Services;

use App\Models\Colony;
use App\Models\City;
use App\Models\Room;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ColonyManagementService
{
    /**
     * Unified master project / colony types supported across Web and Mobile APIs.
     */
    public const PROJECT_TYPES = [
        'plotted_development'    => ['label' => 'Plotted Development (Plots)',  'category' => 'plot',        'badge_color' => 'emerald'],
        'residential_plots'      => ['label' => 'Residential Plots',            'category' => 'plot',        'badge_color' => 'emerald'],
        'commercial_plots'       => ['label' => 'Commercial Plots',             'category' => 'commercial',  'badge_color' => 'amber'],
        'gated_township'         => ['label' => 'Gated Township',               'category' => 'township',    'badge_color' => 'indigo'],
        'built_houses'           => ['label' => 'Ready Built Houses / Villas',  'category' => 'residential', 'badge_color' => 'purple'],
        'multistorey_apartments' => ['label' => 'Multi-Storey Apartments',      'category' => 'residential', 'badge_color' => 'sky'],
        'mixed_township'         => ['label' => 'Mixed Township (Plots + Villas)','category' => 'mixed',     'badge_color' => 'blue'],
        'farm_house'             => ['label' => 'Farm House Project',           'category' => 'farmhouse',   'badge_color' => 'teal'],
        'industrial_park'        => ['label' => 'Industrial Park / Logistics',  'category' => 'commercial',  'badge_color' => 'slate'],
    ];

    /**
     * Get array of project types formatted for select options & APIs.
     */
    public function getProjectTypesList(): array
    {
        $list = [];
        foreach (self::PROJECT_TYPES as $key => $meta) {
            $list[] = [
                'key'         => $key,
                'label'       => $meta['label'],
                'category'    => $meta['category'],
                'badge_color' => $meta['badge_color'],
            ];
        }
        return $list;
    }

    /**
     * Resolve project type label.
     */
    public function getProjectTypeLabel(?string $type): string
    {
        return self::PROJECT_TYPES[$type]['label'] ?? ucwords(str_replace('_', ' ', $type ?? 'Township'));
    }

    /**
     * Clean array input (tags / list items / highlights)
     */
    public function cleanArrayInput($input): ?array
    {
        if (is_string($input)) {
            $items = array_map('trim', explode(',', $input));
        } elseif (is_array($input)) {
            $items = array_map('trim', $input);
        } else {
            return null;
        }

        $items = array_values(array_filter($items, fn ($val) => $val !== ''));
        return !empty($items) ? $items : null;
    }

    /**
     * Clean key-value input (specifications)
     */
    public function cleanKeyValueInput($input): ?array
    {
        if (!is_array($input)) return null;

        $cleaned = [];
        foreach ($input as $row) {
            if (isset($row['key'], $row['value']) && trim((string)$row['key']) !== '') {
                $cleaned[trim((string)$row['key'])] = trim((string)$row['value']);
            }
        }

        return !empty($cleaned) ? $cleaned : null;
    }

    /**
     * Process unit configurations from dynamic form or JSON.
     */
    public function processUnitConfigurations(Request $request): ?array
    {
        $configs = $request->input('unit_configurations');
        if (!is_array($configs) || empty($configs)) {
            return null;
        }

        $cleaned = [];
        foreach ($configs as $unit) {
            $name = trim((string)($unit['name'] ?? ''));
            if ($name === '') continue;

            $cleaned[] = [
                'type'      => trim((string)($unit['type'] ?? 'Plot')),
                'name'      => $name,
                'size'      => trim((string)($unit['size'] ?? '')),
                'dimension' => trim((string)($unit['dimension'] ?? '')),
                'price'     => trim((string)($unit['price'] ?? '')),
                'price_num' => (float)($unit['price_num'] ?? 0),
                'facing'    => trim((string)($unit['facing'] ?? '')),
                'status'    => trim((string)($unit['status'] ?? 'Available')),
            ];
        }

        return !empty($cleaned) ? $cleaned : null;
    }

    /**
     * Process nearby places / connectivity from dynamic form.
     */
    public function processNearbyPlaces(Request $request): ?array
    {
        $places = $request->input('nearby_places');
        if (!is_array($places) || empty($places)) {
            return null;
        }

        $cleaned = [];
        foreach ($places as $item) {
            $name = trim((string)($item['name'] ?? ''));
            if ($name === '') continue;

            $cleaned[] = [
                'category' => trim((string)($item['category'] ?? 'Landmark')),
                'name'     => $name,
                'distance' => trim((string)($item['distance'] ?? '')),
            ];
        }

        return !empty($cleaned) ? $cleaned : null;
    }

    /**
     * Duplicate colony detection algorithm.
     */
    public function findDuplicates(string $name, ?string $city = null, ?int $cityId = null, ?int $excludeId = null): array
    {
        if (!Setting::isColoniesEnabled()) {
            return [];
        }

        $rawName = trim($name);
        if (strlen($rawName) < 3) {
            return [];
        }

        // Clean noise keywords like "colony", "nagar", "township", "society"
        $noiseWords = ['colony', 'township', 'society', 'enclave', 'residency', 'city', 'phase', 'scheme', 'nagar', 'heights', 'plots', 'avenue', 'villas', 'campus'];
        $cleanName = preg_replace('/\b(' . implode('|', $noiseWords) . ')\b/i', '', $rawName);
        $cleanName = trim(preg_replace('/[^a-zA-Z0-9\s]/', '', (string)$cleanName));

        $query = Colony::query()
            ->withCount('rooms')
            ->when($excludeId, fn ($q) => $q->where('id', '!=', $excludeId));

        $actor = Auth::user();
        if ($actor?->role === 'colony_owner') {
            $query->where(function ($visible) use ($actor) {
                $visible->where(function ($public) {
                    $public->where('status', 'active')
                        ->where('is_verified', true)
                        ->where('verification_status', 'verified');
                })->orWhere('user_id', $actor->id);
            });
        } elseif ($actor?->role === 'admin' && !$actor->isSuperAdmin()) {
            $query->forStaff($actor);
        }

        if ($cityId) {
            $query->where(function ($q) use ($cityId, $city) {
                $q->where('city_id', $cityId)
                  ->when($city, fn ($sub) => $sub->orWhere('city', 'like', "%{$city}%"));
            });
        } elseif ($city) {
            $query->where('city', 'like', "%{$city}%");
        }

        $results = $query->where(function ($q) use ($rawName, $cleanName) {
            $q->where('name', 'like', "%{$rawName}%");
            if (strlen($cleanName) >= 3) {
                $q->orWhere('name', 'like', "%{$cleanName}%");
            }
        })
        ->take(6)
        ->get(['id', 'slug', 'name', 'locality', 'city', 'status', 'is_verified']);

        return $results->map(fn ($d) => [
            'id'               => $d->id,
            'name'             => $d->name,
            'locality'         => $d->locality ?? $d->city,
            'city'             => $d->city,
            'status'           => $d->status,
            'is_verified'      => (bool)$d->is_verified,
            'properties_count' => $d->rooms_count,
            'url'              => route('colonies.show', $d->slug ?: $d->id),
        ])->toArray();
    }

    /**
     * Fetch colonies by city for dynamic AJAX dropdowns.
     */
    public function getColoniesForCity(?string $city, ?int $cityId = null): array
    {
        if (empty($city) && empty($cityId)) {
            return [];
        }

        return Colony::query()
            ->active()
            ->where(function ($query) use ($city, $cityId) {
                if ($cityId) {
                    $query->where('city_id', $cityId);
                }

                if ($city) {
                    $cityId
                        ? $query->orWhere('city', 'like', "%{$city}%")
                        : $query->where('city', 'like', "%{$city}%");
                }
            })
            ->orderBy('name')
            ->get(['id', 'name', 'locality', 'city', 'project_type'])
            ->map(fn ($c) => [
                'id'           => $c->id,
                'name'         => $c->name,
                'locality'     => $c->locality,
                'city'         => $c->city,
                'project_type' => $c->project_type,
                'label'        => $c->name . ($c->locality ? " ({$c->locality})" : ""),
            ])
            ->toArray();
    }

    /**
     * Compute real-time property counts for a colony.
     */
    public function syncColonyRoomCounts(Colony $colony): array
    {
        $rooms = Room::where('colony_id', $colony->id)->get();

        $totalProperties = $rooms->count();
        $rentProperties  = $rooms->where('purpose', 'rent')->count();
        $saleProperties  = $rooms->where('purpose', 'sell')->count();
        $availableRooms  = $rooms->whereIn('status', ['active'])->count();
        $bookedRooms     = $rooms->whereIn('status', ['booked', 'rented', 'sold', 'under_offer'])->count();

        return [
            'total'     => $totalProperties,
            'for_rent'  => $rentProperties,
            'for_sale'  => $saleProperties,
            'available' => $availableRooms,
            'booked'    => $bookedRooms,
        ];
    }
}

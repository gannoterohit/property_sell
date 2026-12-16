<?php

namespace App\Services;

use App\Models\RoomOption;
use App\Models\Setting;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class RoomQueryService
{
    /**
     * Filter a room query by an admin-managed room option group.
     */
    public function applyOptionFilter(Builder $query, string $group, $value): void
    {
        $column = match ($group) {
            'room_type'       => 'room_type_option_id',
            'furnishing_type' => 'furnishing_option_id',
            'tenant_type'     => 'tenant_option_id',
            default           => null,
        };

        if ($column === null) {
            return;
        }

        $values = is_array($value) ? $value : [$value];
        $ids = [];

        foreach ($values as $item) {
            if ($item === null || $item === '') {
                continue;
            }

            if (is_numeric($item)) {
                $ids[] = (int) $item;
                continue;
            }

            $option = RoomOption::active()
                ->where('group', $group)
                ->where('key', (string) $item)
                ->first();

            if ($option) {
                $ids[] = $option->id;
            }
        }

        $ids = array_values(array_unique(array_filter($ids)));

        if (!empty($ids)) {
            $query->whereIn($column, $ids);
        }
    }

    /**
     * Apply module-aware purpose filter (rent vs sell) with Admin Settings enforcement.
     */
    public function applyPurposeFilter(Builder $query, ?string $requestedPurpose = null): string
    {
        $rentEnabled = Setting::isRentEnabled();
        $sellEnabled = Setting::isSellEnabled();

        if (!$rentEnabled && !$sellEnabled) {
            $query->whereRaw('1 = 0');
            return 'none';
        }

        if (!$sellEnabled && $rentEnabled) {
            $query->where('purpose', 'rent');
            return 'rent';
        }

        if (!$rentEnabled && $sellEnabled) {
            $query->where('purpose', 'sell');
            return 'sell';
        }

        $purpose = in_array($requestedPurpose, ['rent', 'sell'], true) ? $requestedPurpose : 'rent';
        if ($requestedPurpose && in_array($requestedPurpose, ['rent', 'sell'], true)) {
            $query->where('purpose', $requestedPurpose);
        }

        return $purpose;
    }

    /**
     * Apply common search and attribute filters to a Room query builder.
     */
    public function applyFilters(Builder $query, Request $request): Builder
    {
        // Keyword Search (support both 'q' and 'search')
        $searchTerm = trim((string) ($request->input('q', $request->input('search', ''))));
        if ($searchTerm !== '') {
            $query->where(function ($searchQuery) use ($searchTerm) {
                $searchQuery->where('title', 'like', "%{$searchTerm}%")
                    ->orWhere('description', 'like', "%{$searchTerm}%")
                    ->orWhere('city', 'like', "%{$searchTerm}%")
                    ->orWhere('address', 'like', "%{$searchTerm}%")
                    ->orWhere('landmarks', 'like', "%{$searchTerm}%");
            });
        }

        // Rent range filter
        if (Setting::isRentEnabled() && $request->filled('min_rent')) {
            $query->where('rent', '>=', (float) $request->min_rent);
        }
        if (Setting::isRentEnabled() && $request->filled('max_rent')) {
            $query->where('rent', '<=', (float) $request->max_rent);
        }

        // Price range filter
        if (Setting::isSellEnabled() && $request->filled('min_price')) {
            $query->where('price', '>=', (float) $request->min_price);
        }
        if (Setting::isSellEnabled() && $request->filled('max_price')) {
            $query->where('price', '<=', (float) $request->max_price);
        }

        // Possession status
        if ($request->filled('possession_status') && in_array($request->possession_status, ['ready_to_move', 'under_construction'], true)) {
            $query->where('possession_status', $request->possession_status);
        }

        // Property types & categories
        if ($request->filled('property_type_id')) {
            $query->whereIn('property_type_id', (array) $request->property_type_id);
        }
        if ($request->filled('property_category_id')) {
            $query->whereIn('property_category_id', (array) $request->property_category_id);
        }

        // Area in sqft
        if ($request->filled('min_area_sqft')) {
            $query->where('area_sqft', '>=', (float) $request->min_area_sqft);
        }
        if ($request->filled('max_area_sqft')) {
            $query->where('area_sqft', '<=', (float) $request->max_area_sqft);
        }

        // Listing type (owner / broker)
        if ($request->filled('listing_type')) {
            $query->where('listing_type', $request->listing_type);
        }

        // Colony ID
        if (Setting::isColoniesEnabled() && $request->filled('colony_id')) {
            $query->where('colony_id', $request->colony_id);
        }

        // Locality / Area / Landmarks text filter
        if ($request->filled('area')) {
            $area = trim((string) $request->area);
            if ($area !== '') {
                $query->where(function ($q) use ($area) {
                    $q->where('address', 'like', '%' . $area . '%')
                      ->orWhere('landmarks', 'like', '%' . $area . '%');
                });
            }
        }

        // Room Options Filters
        $furnishing = $request->input('furnishing_option_id', $request->input('furnishing_type'));
        if ($furnishing !== null && $furnishing !== '') {
            $this->applyOptionFilter($query, 'furnishing_type', $furnishing);
        }
        $tenant = $request->input('tenant_option_id', $request->input('tenant_type'));
        if ($tenant !== null && $tenant !== '') {
            $this->applyOptionFilter($query, 'tenant_type', $tenant);
        }
        $roomType = $request->input('room_type_option_id', $request->input('room_type'));
        if ($roomType !== null && $roomType !== '') {
            $this->applyOptionFilter($query, 'room_type', $roomType);
        }

        // Amenities JSON contains
        if ($request->filled('amenities')) {
            $amenities = $request->amenities;
            if (is_array($amenities)) {
                foreach ($amenities as $amenity) {
                    $query->whereJsonContains('amenities', $amenity);
                }
            } else {
                $query->whereJsonContains('amenities', $amenities);
            }
        }

        // Availability
        if ($request->filled('available_now') && $request->available_now == '1') {
            $query->where('availability_from', '<=', now()->toDateString());
        } elseif ($request->filled('availability_from')) {
            $query->where('availability_from', '<=', $request->availability_from);
        }

        return $query;
    }

    /**
     * Apply common sorting to Room query builder.
     */
    public function applySorting(Builder $query, ?string $sortBy, bool $hasDistance = false): Builder
    {
        $query->orderBy('is_featured', 'desc');

        if ($hasDistance) {
            $query->orderBy('distance', 'asc');
        }

        if ($sortBy === 'rent_asc' || $sortBy === 'rent_desc') {
            if (!Setting::isRentEnabled()) {
                $sortBy = null;
            }
        }
        if ($sortBy === 'price_asc' || $sortBy === 'price_desc') {
            if (!Setting::isSellEnabled()) {
                $sortBy = null;
            }
        }

        return match ($sortBy) {
            'rent_asc'   => $query->orderBy('rent', 'asc'),
            'rent_desc'  => $query->orderBy('rent', 'desc'),
            'price_asc'  => $query->orderByRaw('COALESCE(NULLIF(price, 0), rent) ASC'),
            'price_desc' => $query->orderByRaw('COALESCE(NULLIF(price, 0), rent) DESC'),
            default      => $query->orderBy('created_at', 'desc'),
        };
    }
}

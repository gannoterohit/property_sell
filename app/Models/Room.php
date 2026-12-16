<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Room extends Model
{
    use SoftDeletes, \App\Traits\HasStaffScope;
    protected $fillable = [
        'slug',
        'user_id',
        'title',
        'description',
        'type',
        'property_type_id',
        'property_category_id',
        'room_type_option_id',
        'furnishing_option_id',
        'tenant_option_id',
        'amenities',
        'purpose',
        'rent',
        'price',
        'deposit',
        'area_sqft',
        'possession_status',
        'ownership_type',
        'city',
        'state',
        'country',
        'address',
        'hide_exact_address',
        'latitude',
        'longitude',
        'availability_from',
        'status',
        'listing_status',
        'video_url',
        'video',
        'photo',
        'photos',
        'landmarks',
        'is_featured',
        'listing_fee_paid',
        'listing_payment_id',
        'listing_type',
        'broker_fee',
        'broker_id',
        'colony_id',
        'expires_at',
        'moderation_status',
        'moderation_note',
        'features',
        'verified_by',
        'verified_at',
        'approved_by',
        'approved_at',
        'published_at',
    ];

    protected $casts = [
        'is_featured'         => 'boolean',
        'listing_fee_paid'    => 'boolean',
        'hide_exact_address'  => 'boolean',
        'area_sqft'           => 'decimal:2',
        'price'               => 'integer',
        'photos'              => 'array',
        'amenities'           => 'array',
        'landmarks'           => 'array',
        'features'            => 'array',
        'expires_at'          => 'datetime',
        'verified_at'         => 'datetime',
        'approved_at'         => 'datetime',
        'published_at'        => 'datetime',
    ];

    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by')->withTrashed();
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by')->withTrashed();
    }

    /**
     * Get display address with anti-bypass privacy protection if enabled.
     */
    public function displayAddress(): string
    {
        if ($this->hide_exact_address) {
            $landmarkStr = '';
            if (is_array($this->landmarks) && count($this->landmarks) > 0) {
                $landmarkStr = implode(', ', array_slice($this->landmarks, 0, 2));
            } elseif (is_string($this->landmarks) && !empty(trim($this->landmarks))) {
                $landmarkStr = trim($this->landmarks);
            }

            if (!empty($landmarkStr)) {
                return 'Near ' . $landmarkStr . ', ' . $this->city;
            }
            return 'Prime Locality, ' . $this->city;
        }

        return $this->address ?: $this->city;
    }

    public function hasProtectedAddress(): bool
    {
        return (bool) $this->hide_exact_address;
    }

    // =========================================================
    // SELL / RENT HELPER METHODS
    // =========================================================

    /**
     * Is this a "For Rent" listing?
     */
    public function isForRent(): bool
    {
        return ($this->purpose ?? 'rent') !== 'sell';
    }

    /**
     * Is this a "For Sale" listing?
     */
    public function isForSell(): bool
    {
        return ($this->purpose ?? 'rent') === 'sell';
    }

    /**
     * Smart price display:
     * - Rent: "₹15,000/mo"
     * - Sell: "₹45.5 L" or "₹1.2 Cr"
     */
    public function displayPrice(): string
    {
        if ($this->isForSell()) {
            $price = (int) ($this->price ?? 0);
            if ($price >= 10_000_000) {
                return '₹' . rtrim(rtrim(number_format($price / 10_000_000, 2), '0'), '.') . ' Cr';
            }
            if ($price >= 100_000) {
                return '₹' . rtrim(rtrim(number_format($price / 100_000, 2), '0'), '.') . ' L';
            }
            return '₹' . number_format($price);
        }
        return '₹' . number_format((int) ($this->rent ?? 0)) . '/mo';
    }

    /**
     * Human-readable possession status label.
     */
    public function possessionLabel(): string
    {
        return match ($this->possession_status) {
            'ready_to_move'      => 'Ready to Move',
            'under_construction' => 'Under Construction',
            default              => 'N/A',
        };
    }

    /**
     * Inventory status checks
     */
    public function isAvailable(): bool
    {
        return $this->status === 'active';
    }

    public function isRented(): bool
    {
        return in_array($this->status, ['booked', 'rented'], true);
    }

    public function isSold(): bool
    {
        return $this->status === 'sold';
    }

    public function isUnderOffer(): bool
    {
        return $this->status === 'under_offer';
    }

    public function inventoryStatusLabel(): string
    {
        if ($this->isForSell()) {
            return match ($this->status) {
                'sold'        => 'Sold Out',
                'under_offer' => 'Under Offer',
                'active'      => 'Available for Sale',
                'booked'      => 'Sold Out',
                'inactive'    => 'Paused',
                default       => 'Under Review',
            };
        }

        return match ($this->status) {
            'rented', 'booked' => 'Rented Out',
            'under_offer'      => 'Under Discussion',
            'active'           => 'Available for Rent',
            'inactive'         => 'Paused',
            default            => 'Under Review',
        };
    }

    /**
     * Contextual noun for the listing (Property / Flat / Plot / Room)
     */
    public function propertyNoun(): string
    {
        if ($this->isPlot()) {
            return 'Plot / Land';
        }
        if ($this->isCommercial()) {
            return 'Commercial Property';
        }
        if ($this->isForSell()) {
            return $this->propertyCategory?->name ?? ($this->propertyType?->name ?? 'Property');
        }
        return $this->propertyCategory?->name ?? ($this->propertyType?->name ?? 'Property');
    }

    /**
     * Helper to retrieve an attribute from features JSON.
     */
    public function feature(string $key, mixed $default = null): mixed
    {
        return data_get($this->features, $key, $default);
    }

    public function isCommercial(): bool
    {
        $typeName = strtolower($this->propertyType?->slug ?? $this->propertyType?->name ?? '');
        return in_array($typeName, ['shop', 'office', 'showroom', 'warehouse'], true) || !empty($this->feature('commercial_type'));
    }

    public function isPlot(): bool
    {
        $typeName = strtolower($this->propertyType?->slug ?? $this->propertyType?->name ?? '');
        return str_contains($typeName, 'plot') || str_contains($typeName, 'land');
    }

    public function ratePerSqft(): ?float
    {
        $area = (float) ($this->feature('super_builtup_area') ?: ($this->feature('carpet_area') ?: $this->area_sqft));
        if ($area <= 0) return null;

        if ($this->isForSell() && $this->price > 0) {
            return round($this->price / $area);
        }
        if ($this->isForRent() && $this->rent > 0) {
            return round($this->rent / $area, 1);
        }
        return null;
    }

    // =========================================================
    // QUERY SCOPES FOR PURPOSE
    // =========================================================

    /** Scope: only rent listings */
    public function scopeForRent($query)
    {
        return $query->where('purpose', 'rent');
    }

    /** Scope: only sell listings */
    public function scopeForSell($query)
    {
        return $query->where('purpose', 'sell');
    }

    /** Scope: filter by purpose (rent|sell), or no filter if null/empty */
    public function scopePurpose($query, ?string $purpose)
    {
        if ($purpose && in_array($purpose, ['rent', 'sell'], true)) {
            return $query->where('purpose', $purpose);
        }
        return $query;
    }

    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }

    public function expiresInDays(): ?int
    {
        if (!$this->expires_at) return null;
        return (int) now()->diffInDays($this->expires_at, false);
    }

    /**
     * Anti-bypass: Detect direct phone numbers, emails, or contact phrases in text.
     */
    public static function detectContactInfoInText(?string $text): array
    {
        if (empty($text)) {
            return ['flagged' => false, 'count' => 0, 'matches' => []];
        }

        $found = [];

        // Match standard 10-digit Indian numbers starting with 6, 7, 8, 9
        if (preg_match_all('/\b(?:(?:\+|0{0,2})91[\s-]*)?[6-9]\d{9}\b/', $text, $matches)) {
            foreach ($matches[0] as $m) {
                $found[] = trim($m);
            }
        }

        // Match spaced/formatted numbers like 98765 43210 or 9 8 7 6 5 4 3 2 1 0 or 9876-543-210
        if (preg_match_all('/[6-9](?:[\s\-\.]*\d){9}/', $text, $matches)) {
            foreach ($matches[0] as $m) {
                $found[] = trim($m);
            }
        }

        // Match evasion keywords like "call me at 98...", "whatsapp on 98...", "contact 98..."
        if (preg_match_all('/(?:call|whatsapp|contact|ph(?:one)?|mob(?:ile)?)\s*(?:me|on|at|no|number)?\s*[:=\-]?\s*(\d{5,12})/i', $text, $matches)) {
            foreach ($matches[0] as $m) {
                $found[] = trim($m);
            }
        }

        // Match email addresses
        if (preg_match_all('/[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}/', $text, $matches)) {
            foreach ($matches[0] as $m) {
                $found[] = trim($m);
            }
        }

        $found = array_values(array_unique($found));

        return [
            'flagged' => !empty($found),
            'count'   => count($found),
            'matches' => array_slice($found, 0, 3),
        ];
    }

    public function detectDirectContactInfo(): array
    {
        $text = ($this->title ?? '') . ' ' . ($this->description ?? '') . ' ' . ($this->address ?? '');
        return self::detectContactInfoInText($text);
    }

    /**
     * Detect suspected duplicate listings in the same city with identical address or title/rent.
     */
    public function getSuspectedDuplicates(int $limit = 3)
    {
        if (!$this->exists) {
            return collect();
        }

        $query = static::where('id', '!=', $this->id);

        if ($this->city) {
            $query->where('city', $this->city);
        }

        $cleanAddress = trim((string)$this->address);
        $cleanTitle = trim((string)$this->title);

        $query->where(function ($q) use ($cleanAddress, $cleanTitle) {
            if (strlen($cleanAddress) >= 6) {
                $q->where('address', $cleanAddress);
            }
            if (strlen($cleanTitle) >= 6) {
                $q->orWhere(function ($sq) use ($cleanTitle) {
                    $sq->where('title', $cleanTitle)
                       ->where('rent', $this->rent);
                });
            }
        });

        return $query->limit($limit)->get(['id', 'slug', 'title', 'rent', 'city', 'address', 'listing_status', 'user_id', 'created_at']);
    }


    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }

    /**
     * Retrieve the model for a bound value.
     *
     * @param  mixed  $value
     * @param  string|null  $field
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function resolveRouteBinding($value, $field = null)
    {
        return $this->where('slug', $value)
            ->orWhere('id', $value)
            ->first();
    }

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($room) {
            if (!$room->slug) {
                $room->slug = static::generateUniqueSlug($room->title);
            }
        });

        static::updating(function ($room) {
            if ($room->isDirty('title') && !$room->isDirty('slug')) {
                $room->slug = static::generateUniqueSlug($room->title);
            }
        });

        static::updated(function ($room) {
            // Check if rent or price dropped
            $oldRent = (float) $room->getOriginal('rent');
            $newRent = (float) $room->rent;
            $oldPrice = (float) $room->getOriginal('price');
            $newPrice = (float) $room->price;

            $priceDropped = false;
            $previousVal = 0;
            $currentVal = 0;

            if ($oldRent > 0 && $newRent > 0 && $newRent < $oldRent) {
                $priceDropped = true;
                $previousVal = $oldRent;
                $currentVal = $newRent;
            } elseif ($oldPrice > 0 && $newPrice > 0 && $newPrice < $oldPrice) {
                $priceDropped = true;
                $previousVal = $oldPrice;
                $currentVal = $newPrice;
            }

            if ($priceDropped) {
                \App\Services\NotificationService::notifyPriceDrop($room, $previousVal, $currentVal);
            }
        });

        static::deleting(function ($room) {
            foreach ($room->publicMediaPaths() as $path) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($path);
            }
        });
    }

    /**
     * Generate a unique slug.
     */
    public static function generateUniqueSlug($title)
    {
        $slug = \Illuminate\Support\Str::slug($title);
        $originalSlug = $slug;
        $count = 1;

        while (static::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        return $slug;
    }

    
    public function owner() {
        return $this->belongsTo(User::class,'user_id');
    }

    /**
     * Alias for owner relationship
     */
    public function user() {
        return $this->belongsTo(User::class,'user_id');
    }

    public function broker() {
        return $this->belongsTo(User::class, 'broker_id');
    }

    public function propertyType()
    {
        return $this->belongsTo(PropertyType::class, 'property_type_id');
    }

    public function propertyCategory()
    {
        return $this->belongsTo(PropertyCategory::class, 'property_category_id');
    }

    public function roomTypeOption()
    {
        return $this->belongsTo(RoomOption::class, 'room_type_option_id');
    }

    public function furnishingOption()
    {
        return $this->belongsTo(RoomOption::class, 'furnishing_option_id');
    }

    public function tenantOption()
    {
        return $this->belongsTo(RoomOption::class, 'tenant_option_id');
    }


    public function complaints() {
        return $this->hasMany(Complaint::class);
    }

    public function colony()
    {
        return $this->belongsTo(Colony::class);
    }
    
    public function rejectionReasons()
    {
        return $this->belongsToMany(RejectionReason::class, 'room_rejection_reason');
    }

    public function getPhotoUrlAttribute()
    {
        $url = null;
        if (!$this->photo) {
            if ($this->photos && count($this->photos) > 0) {
                $url = $this->photos[0];
            } else {
                return asset('assets/images/default-room.svg');
            }
        } else {
            $url = $this->photo;
        }

        return $this->resolvePublicMediaUrl($url);
    }

    public function displayPhotoUrl(): string
    {
        return $this->photo_url;
    }

    public function getPhotoUrlsAttribute()
    {
        $urls = [];
        if ($this->photos && is_array($this->photos)) {
            foreach ($this->photos as $photo) {
                $urls[] = $this->resolvePublicMediaUrl($photo);
            }
        }
        
        if (empty($urls) && $this->photo) {
            $urls[] = $this->resolvePublicMediaUrl($this->photo);
        }

        return $urls;
    }

    public function publicMediaPaths(): array
    {
        $paths = array_merge([$this->photo], $this->photos ?: [], [$this->video]);

        return collect($paths)
            ->filter(fn ($path) => is_string($path) && $path !== '' && ! preg_match('/^https?:\/\//', $path))
            ->map(function ($path) {
                $path = ltrim($path, '/');
                return str_starts_with($path, 'storage/') ? substr($path, strlen('storage/')) : $path;
            })
            ->unique()
            ->values()
            ->all();
    }

    private function resolvePublicMediaUrl(?string $path): string
    {
        if (!$path) {
            return asset('assets/images/default-room.svg');
        }

        if (preg_match('/^https?:\/\//', $path)) {
            return $path;
        }

        $path = ltrim($path, '/');
        if (str_starts_with($path, 'storage/')) {
            $path = substr($path, strlen('storage/'));
        }

        return asset('storage/' . $path);
    }

    public function roomTypeLabel(): string
    {
        if ($this->relationLoaded('roomTypeOption') && $this->roomTypeOption) {
            return $this->roomTypeOption->label;
        }

        if ($this->room_type_option_id) {
            $label = RoomOption::getLabel('room_type', $this->room_type_option_id);
            if ($label !== 'N/A') {
                return $label;
            }
        }

        if ($this->feature('commercial_type')) {
            return $this->feature('commercial_type');
        }

        if ($this->isPlot()) {
            return 'Plot / Land';
        }

        if ($this->propertyCategory?->name) {
            return $this->propertyCategory->name;
        }

        return $this->propertyType?->name ?? 'Property';
    }

    public function furnishingTypeLabel(): string
    {
        if ($this->isPlot()) {
            return 'Not Applicable (Plot)';
        }

        if ($this->relationLoaded('furnishingOption') && $this->furnishingOption) {
            return $this->furnishingOption->label;
        }

        if ($this->furnishing_option_id) {
            $label = RoomOption::getLabel('furnishing_type', $this->furnishing_option_id);
            if ($label !== 'N/A') {
                return $label;
            }
        }

        return $this->feature('furnishing_type', 'Unfurnished');
    }

    public function tenantTypeLabel(): string
    {
        if ($this->isForSell()) {
            return 'Open to All Buyers';
        }

        if ($this->relationLoaded('tenantOption') && $this->tenantOption) {
            return $this->tenantOption->label;
        }

        if ($this->tenant_option_id) {
            $label = RoomOption::getLabel('tenant_type', $this->tenant_option_id);
            if ($label !== 'N/A') {
                return $label;
            }
        }

        return $this->feature('tenant_type', 'All / Family / Bachelor');
    }

    public function scopePublicVisible($query)
    {
        $rentEnabled = Setting::isRentEnabled();
        $sellEnabled = Setting::isSellEnabled();
        if (!Setting::isBrokerModuleEnabled()) {
            $query->where(function ($brokerFilter) {
                $brokerFilter->where(function ($listingFilter) {
                    $listingFilter->whereNull('listing_type')
                        ->orWhere('listing_type', '!=', 'broker');
                })->whereNull('broker_id')
                    ->whereDoesntHave('owner', fn ($owner) => $owner->where('role', 'broker'));
            });
        }

        if ($rentEnabled && !$sellEnabled) {
            $query->where('purpose', 'rent');
        } elseif (!$rentEnabled && $sellEnabled) {
            $query->where('purpose', 'sell');
        } elseif (!$rentEnabled && !$sellEnabled) {
            $query->whereRaw('0 = 1');
        }

        // Cache active catalog IDs to eliminate 5 correlated subqueries per row
        $activePropertyTypeIds = \Illuminate\Support\Facades\Cache::remember('active_property_type_ids', 300, function () {
            return \App\Models\PropertyType::active()->pluck('id')->all();
        });
        $publicCategoryIds = \Illuminate\Support\Facades\Cache::remember('public_property_category_ids', 300, function () {
            return \App\Models\PropertyCategory::publicSelectable()->pluck('id')->all();
        });
        $activeRoomTypeIds = \Illuminate\Support\Facades\Cache::remember('active_room_type_option_ids', 300, function () {
            return RoomOption::active()->where('group', 'room_type')->pluck('id')->all();
        });
        $activeFurnishingIds = \Illuminate\Support\Facades\Cache::remember('active_furnishing_option_ids', 300, function () {
            return RoomOption::active()->where('group', 'furnishing_type')->pluck('id')->all();
        });
        $activeTenantIds = \Illuminate\Support\Facades\Cache::remember('active_tenant_option_ids', 300, function () {
            return RoomOption::active()->where('group', 'tenant_type')->pluck('id')->all();
        });

        return $query->where('status', 'active')
            ->where('listing_status', 'approved')
            ->where('listing_fee_paid', true)
            ->whereIn('property_type_id', !empty($activePropertyTypeIds) ? $activePropertyTypeIds : [-1])
            ->where(fn ($room) => $room->whereNull('property_category_id')->orWhereIn('property_category_id', $publicCategoryIds))
            ->where(fn ($room) => $room->whereNull('room_type_option_id')->orWhereIn('room_type_option_id', $activeRoomTypeIds))
            ->where(fn ($room) => $room->whereNull('furnishing_option_id')->orWhereIn('furnishing_option_id', $activeFurnishingIds))
            ->where(fn ($room) => $room->whereNull('tenant_option_id')->orWhereIn('tenant_option_id', $activeTenantIds))
            ->whereDoesntHave('owner', fn ($u) => $u->where('is_blocked', true)
                ->orWhere(fn ($broker) => $broker->where('role', 'broker')
                    ->where(fn ($status) => $status->whereNull('broker_verification_status')
                        ->orWhere('broker_verification_status', '!=', 'approved')
                        ->orWhere('is_broker_active', false))))
            ->where(fn ($q) => $q->whereNull('broker_id')->orWhereHas('broker', fn ($b) => $b
                ->where('is_blocked', false)
                ->where('broker_verification_status', 'approved')
                ->where('is_broker_active', true)));
    }

    public function publicAmenities(): array
    {
        $activeLabels = RoomOption::activeLabelsFor('amenity')
            ->map(fn ($label) => mb_strtolower((string) $label))
            ->all();

        return collect($this->amenities ?: [])
            ->filter(fn ($amenity) => in_array(mb_strtolower((string) $amenity), $activeLabels, true))
            ->values()
            ->all();
    }

    /**
     * Calculate distance from given coordinates using Haversine formula
     */
    public function scopeWithDistance($query, float|int $latitude, float|int $longitude)
    {
        return $query->selectRaw(
            '*, (6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))) AS distance',
            [$latitude, $longitude, $latitude]
        );
    }

    /**
     * Filter rooms within a maximum distance radius in kilometers
     */
    public function scopeWithinDistance($query, float|int $latitude, float|int $longitude, float|int $maxKm = 50)
    {
        return $this->scopeWithDistance($query, $latitude, $longitude)
            ->having('distance', '<=', $maxKm);
    }
}

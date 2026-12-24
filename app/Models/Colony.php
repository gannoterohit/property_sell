<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Colony extends Model
{
    use HasFactory, SoftDeletes, \App\Traits\HasStaffScope, \App\Models\Concerns\ClearsSitemapCache;

    protected $fillable = [
        'user_id',
        'city_id',
        'name',
        'slug',
        'tagline',
        'project_type',
        'city',
        'state',
        'locality',
        'sub_locality',
        'pincode',
        'address',
        'landmark',
        'latitude',
        'longitude',
        'google_map_embed_url',
        'total_area',
        'total_units',
        'available_units',
        'road_width_ft',
        'internal_road_width_ft',
        'road_type',
        'water_supply',
        'electricity_type',
        'drainage_type',
        'maintenance_charges',
        'gated_campus',
        'plot_min_size',
        'plot_max_size',
        'price_starting_from',
        'price_max',
        'price_prefix',
        'rate_per_sqft',
        'possession_status',
        'possession_date',
        'launch_year',
        'rera_number',
        'rera_approved',
        'tncp_approved',
        'bank_approved',
        'approved_banks',
        'cover_image',
        'master_layout_image',
        'gallery_images',
        'floor_plan_images',
        'video_url',
        'brochure_file',
        'amenities',
        'highlights',
        'unit_configurations',
        'specifications',
        'nearby_places',
        'developer_name',
        'developer_logo',
        'developer_phone',
        'developer_whatsapp',
        'developer_email',
        'contact_person',
        'description',
        'status',
        'verification_status',
        'rejection_reason',
        'approved_by',
        'approved_at',
        'is_featured',
        'is_verified',
        'views_count',
        'leads_count',
        'meta_title',
        'meta_description',

        // Form alias fields
        'min_price',
        'max_price',
        'price_per_sqft_min',
        'total_plots',
        'available_plots',
        'total_acres',
        'video_tour_url',
        'contact_phone',
        'contact_whatsapp',
        'contact_email',
        'overview',
    ];

    protected $casts = [
        'gallery_images'         => 'array',
        'floor_plan_images'      => 'array',
        'amenities'              => 'array',
        'highlights'             => 'array',
        'unit_configurations'    => 'array',
        'specifications'         => 'array',
        'nearby_places'          => 'array',
        'price_starting_from'    => 'decimal:2',
        'price_max'              => 'decimal:2',
        'rate_per_sqft'          => 'decimal:2',
        'plot_min_size'          => 'decimal:2',
        'plot_max_size'          => 'decimal:2',
        'rera_approved'          => 'boolean',
        'tncp_approved'          => 'boolean',
        'bank_approved'          => 'boolean',
        'gated_campus'           => 'boolean',
        'is_featured'            => 'boolean',
        'is_verified'            => 'boolean',
        'total_units'            => 'integer',
        'available_units'        => 'integer',
        'road_width_ft'          => 'integer',
        'internal_road_width_ft' => 'integer',
        'launch_year'            => 'integer',
        'views_count'            => 'integer',
        'leads_count'            => 'integer',
        'approved_at'            => 'datetime',
    ];

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by')->withTrashed();
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($colony) {
            if (empty($colony->slug)) {
                $baseSlug = Str::slug($colony->name);
                $slug = $baseSlug;
                $counter = 1;
                while (static::where('slug', $slug)->exists()) {
                    $slug = $baseSlug . '-' . $counter++;
                }
                $colony->slug = $slug;
            }

            if (empty($colony->locality)) {
                $colony->locality = $colony->city;
            }

            // Sync city string if city_id is given
            if (!empty($colony->city_id) && empty($colony->city)) {
                $c = City::find($colony->city_id);
                if ($c) {
                    $colony->city = $c->name;
                }
            }
        });
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class, 'city_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function cityRelation(): BelongsTo
    {
        return $this->belongsTo(City::class, 'city_id');
    }

    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class, 'colony_id');
    }

    public function activeRooms(): HasMany
    {
        return $this->rooms()->publicVisible();
    }

    public function rentRooms(): HasMany
    {
        return $this->rooms()->publicVisible()->forRent();
    }

    public function sellRooms(): HasMany
    {
        return $this->rooms()->publicVisible()->forSell();
    }

    public function enquiries(): HasMany
    {
        return $this->hasMany(ColonyEnquiry::class, 'colony_id');
    }


    // ==========================================
    // Query Scopes
    // ==========================================

    public function scopeActive($query)
    {
        if (!Setting::isColoniesEnabled()) {
            return $query->whereRaw('0 = 1');
        }

        return $query->where('status', 'active')
            ->where('is_verified', true)
            ->where('verification_status', 'verified');
    }

    public function isPubliclyVisible(): bool
    {
        return Setting::isColoniesEnabled()
            && $this->status === 'active'
            && (bool) $this->is_verified
            && $this->verification_status === 'verified';
    }

    /**
     * Critical fields that require admin re-verification when changed
     * on an already approved/live colony by its Colony Owner.
     */
    public const CRITICAL_MODERATION_FIELDS = [
        'name',
        'slug',
        'project_type',
        'city_id',
        'city',
        'state',
        'locality',
        'sub_locality',
        'pincode',
        'address',
        'rera_number',
        'rera_approved',
        'tncp_approved',
        'bank_approved',
        'approved_banks',
        'developer_name',
        'price_starting_from',
        'price_max',
        'rate_per_sqft',
        'plot_min_size',
        'plot_max_size',
        'total_units',
        'total_area',
        'cover_image',
        'master_layout_image',
        'gallery_images',
        'floor_plan_images',
        'brochure_file',
    ];

    /**
     * Check whether pending updates modify any critical field requiring re-verification.
     */
    public function hasCriticalChanges(): bool
    {
        return $this->isDirty(self::CRITICAL_MODERATION_FIELDS);
    }

    public function mayPreviewAs(?User $user): bool
    {
        // Turning the Colonies module off must close private preview paths too;
        // otherwise an owner could still reach detail/media endpoints that
        // deliberately allow previews for pending submissions.
        if (!Setting::isColoniesEnabled()) {
            return false;
        }

        if ($user?->role === 'colony_owner') {
            return (int) $user->id === (int) $this->user_id;
        }

        if ($user?->role !== 'admin') {
            return false;
        }

        if (!$user->isSuperAdmin() && !$user->hasAdminPermission('colonies.view')) {
            return false;
        }

        return static::query()->forStaff($user)->whereKey($this->getKey())->exists();
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeForCity($query, ?string $city)
    {
        if ($city) {
            return $query->where('city', 'like', '%' . $city . '%');
        }
        return $query;
    }

    public function scopeForType($query, ?string $type)
    {
        if ($type) {
            return $query->where('project_type', $type);
        }
        return $query;
    }

    // ==========================================
    // Attribute Aliases for smooth developer usage
    // ==========================================

    public function minPrice(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->price_starting_from,
            set: fn ($value) => ['price_starting_from' => $value]
        );
    }

    public function maxPrice(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->price_max,
            set: fn ($value) => ['price_max' => $value]
        );
    }

    public function pricePerSqftMin(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->rate_per_sqft,
            set: fn ($value) => ['rate_per_sqft' => $value]
        );
    }

    public function totalPlots(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->total_units,
            set: fn ($value) => ['total_units' => $value]
        );
    }

    public function availablePlots(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->available_units,
            set: fn ($value) => ['available_units' => $value]
        );
    }

    public function totalAcres(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->total_area,
            set: fn ($value) => ['total_area' => $value]
        );
    }

    public function videoTourUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->video_url,
            set: fn ($value) => ['video_url' => $value]
        );
    }

    public function contactPhone(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->developer_phone,
            set: fn ($value) => ['developer_phone' => $value]
        );
    }

    public function contactWhatsapp(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->developer_whatsapp,
            set: fn ($value) => ['developer_whatsapp' => $value]
        );
    }

    public function contactEmail(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->developer_email,
            set: fn ($value) => ['developer_email' => $value]
        );
    }

    public function overview(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->description,
            set: fn ($value) => ['description' => $value]
        );
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->project_type) {
            'residential_plots'       => 'Residential Plots',
            'commercial_plots'        => 'Commercial Plots',
            'gated_township'          => 'Gated Township',
            'built_houses'            => 'Ready Built Houses / Villas',
            'multistorey_apartments'  => 'Multi-Storey Apartments',
            'mixed_township'          => 'Mixed Township (Plots + Villas)',
            'farm_house'              => 'Farm House Project',
            'industrial_park'         => 'Industrial Park / Logistics',
            default                   => 'Plotted Development (Plots)',
        };
    }

    public function getTypeShortLabelAttribute(): string
    {
        return match ($this->project_type) {
            'residential_plots'       => 'Residential Plots',
            'commercial_plots'        => 'Commercial Plots',
            'gated_township'          => 'Gated Township',
            'built_houses'            => 'Houses & Villas',
            'multistorey_apartments'  => 'Flats / Apartments',
            'mixed_township'          => 'Mixed Township',
            'farm_house'              => 'Farm House',
            'industrial_park'         => 'Industrial Park',
            default                   => 'Plotted Development',
        };
    }

    public function getPossessionLabelAttribute(): string
    {
        return match ($this->possession_status) {
            'under_construction' => 'Under Development',
            'new_launch'         => 'New Launch',
            default              => ($this->possession_date && strlen($this->possession_date) < 30 ? $this->possession_date : 'Ready Registry'),
        };
    }

    public function getFormattedPriceRangeAttribute(): string
    {
        if (!$this->price_starting_from && !$this->price_max) {
            return 'Price on Request';
        }

        $min = $this->formatIndianPrice($this->price_starting_from);
        if ($this->price_max && $this->price_max > $this->price_starting_from) {
            return $min . ' - ' . $this->formatIndianPrice($this->price_max);
        }

        return $min . ' onwards';
    }

    public function formatIndianPrice($num): string
    {
        $num = (float) $num;
        if ($num >= 10000000) {
            return '₹' . round($num / 10000000, 2) . ' Cr';
        } elseif ($num >= 100000) {
            return '₹' . round($num / 100000, 2) . ' L';
        } elseif ($num >= 1000) {
            return '₹' . number_format($num);
        }
        return '₹' . (int)$num;
    }

    public function getCoverImageUrlAttribute(): string
    {
        if ($this->cover_image) {
            $path = ltrim($this->cover_image, '/');
            return str_starts_with($path, 'http') ? $path : asset('storage/' . str_replace('storage/', '', $path));
        }

        return asset('assets/images/default-room.svg');
    }

    public function getMasterLayoutUrlAttribute(): ?string
    {
        if ($this->master_layout_image) {
            $path = ltrim($this->master_layout_image, '/');
            return str_starts_with($path, 'http') ? $path : asset('storage/' . str_replace('storage/', '', $path));
        }
        return null;
    }

    public function getDeveloperLogoUrlAttribute(): ?string
    {
        if ($this->developer_logo) {
            $path = ltrim($this->developer_logo, '/');
            return str_starts_with($path, 'http') ? $path : asset('storage/' . str_replace('storage/', '', $path));
        }
        return null;
    }

    public function getBrochureUrlAttribute(): ?string
    {
        if ($this->brochure_file) {
            return route('colonies.brochure', $this);
        }
        return null;
    }

    public function getWhatsappLinkAttribute(): string
    {
        $phone = preg_replace('/[^0-9]/', '', $this->developer_whatsapp ?: $this->developer_phone ?: config('app.support_phone', '919876543210'));
        if (empty($phone)) return '#';

        if (strlen($phone) === 10) {
            $phone = '91' . $phone;
        }

        $loc = $this->landmark ?: $this->address ?: $this->city;
        $text = rawurlencode("Namaste, I am interested in {$this->name} located in {$loc}, {$this->city}. Please share the Master Naksha, brochure, and current price list.");
        return "https://wa.me/{$phone}?text={$text}";
    }
}

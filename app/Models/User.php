<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes; 

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'email_verified_at',
        'avatar',
        'password',
        'phone',
        'city',
        'role',
        'admin_role_id',
        'is_staff_active',
        'last_admin_login_at',
        'wallet',
        'wallet_balance',
        'free_unlocks',
        'is_verified',
        'verification_status',
        'verified_at',
        'is_blocked',
        'block_reason',
        'admin_notes',
        'referral_code',
        'referred_by_id',
        'fcm_token',
        'web_push_token',
        'provider',
        'provider_id',
        'agency_name',
        'agency_address',
        'agency_gst',
        'broker_license',
        'broker_verification_status',
        'broker_verified_at',
        'is_broker_active',
        'broker_approved_at',
        'broker_rejected_reason',
        'broker_total_listings',
        'broker_active_listings',
        'broker_featured_listings',
        'broker_subscription_expires_at',
        'broker_subscription_listings_limit',
        'broker_subscription_listings_used',
        'is_featured_agency',
        'featured_agency_expires_at',
        'broker_rating',
        'broker_reviews_count',
        'team',
        'force_logout_at',
    ];

    protected static function booted()
    {
        static::creating(function ($user) {
            if (!$user->referral_code) {
                $user->referral_code = static::generateUniqueReferralCode();
            }
        });
    }

    public static function generateUniqueReferralCode()
    {
        do {
            $code = strtoupper(\Illuminate\Support\Str::random(8));
        } while (static::where('referral_code', $code)->exists());

        return $code;
    }

    public function referrer()
    {
        return $this->belongsTo(User::class, 'referred_by_id');
    }

    public function referrals()
    {
        return $this->hasMany(User::class, 'referred_by_id');
    }


    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'is_blocked' => 'boolean',
            'wallet_balance' => 'decimal:2',
            'is_staff_active' => 'boolean',
            'last_admin_login_at' => 'datetime',
            'force_logout_at' => 'datetime',
            'verified_at' => 'datetime',
            'broker_verified_at' => 'datetime',
            'is_broker_active' => 'boolean',
            'broker_approved_at' => 'datetime',
            'broker_subscription_expires_at' => 'datetime',
            'is_featured_agency' => 'boolean',
            'featured_agency_expires_at' => 'datetime',
            'broker_rating' => 'float',
            'broker_reviews_count' => 'integer',
        ];
    }

    public function rooms() {
        return $this->hasMany(Room::class);
    }
    public function colonies() {
        return $this->hasMany(Colony::class);
    }
    public function assignedColonies(): BelongsToMany
    {
        return $this->belongsToMany(Colony::class, 'colony_brokers', 'broker_id', 'colony_id')
                    ->withPivot(['id', 'status', 'designation', 'commission_note'])
                    ->withTimestamps();
    }
    public function activeAssignedColonies(): BelongsToMany
    {
        return $this->assignedColonies()->wherePivot('status', 'active');
    }
    public function isDeveloper(): bool { return $this->role === 'developer' || $this->role === 'builder'; }
    public function isOwner(): bool { return $this->role === 'owner'; }
    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isBrokerApproved(): bool
    {
        return $this->broker_verification_status === 'approved' && $this->is_broker_active;
    }

    public function subscriptions() {
        return $this->hasMany(Subscription::class);
    }
    public function payments() { return $this->hasMany(Payment::class); }
    public function enquiries() { return $this->hasMany(Enquiry::class); }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }


    public function cityAlerts()
    {
        return $this->hasMany(CityAlert::class);
    }

    public function complaints()
    {
        return $this->hasMany(Complaint::class);
    }

    public function adminRole()
    {
        return $this->belongsTo(AdminRole::class);
    }

    public function adminActivities()
    {
        return $this->hasMany(AdminActivityLog::class, 'actor_id');
    }

    public function isSuperAdmin(): bool
    {
        if ($this->role !== 'admin' || !$this->is_staff_active) return false;
        if (!$this->admin_role_id) return true;
        $role = $this->adminRole;
        if (!$role) return false;
        return $role->slug === 'super_admin' || in_array('*', $role->permissions ?? [], true);
    }

    public function hasAdminPermission(string $permission): bool
    {
        if ($this->role !== 'admin' || !$this->is_staff_active) return false;
        if ($this->isSuperAdmin()) return true;

        $permissions = $this->adminRole?->permissions ?? [];
        if (in_array('*', $permissions, true) || in_array($permission, $permissions, true)) {
            return true;
        }

        // Granular fallback mapping for backward compatibility with coarse role permissions
        $legacyMap = [
            'listings.view' => ['properties.view', 'colonies.view', 'dashboard.view'],
            'listings.manage' => [
                'properties.view', 'properties.create', 'properties.edit', 'properties.delete',
                'properties.approve', 'properties.reject', 'properties.publish', 'properties.unpublish', 'properties.export',
                'colonies.view', 'colonies.create', 'colonies.edit', 'colonies.delete', 'colonies.verify', 'colonies.approve', 'colonies.publish', 'colonies.export',
                'room_options.manage', 'property_types.manage', 'property_categories.manage', 'rejection_reasons.manage'
            ],
            'people.view' => ['users.view', 'owners.view'],
            'people.manage' => ['users.view', 'users.create', 'users.edit', 'users.block', 'users.delete', 'users.verify', 'users.export', 'owners.view', 'owners.create', 'owners.edit', 'owners.delete'],
            'brokers.view' => ['brokers.view', 'brokers.reviews'],
            'brokers.manage' => ['brokers.view', 'brokers.create', 'brokers.edit', 'brokers.verify', 'brokers.approve', 'brokers.reject', 'brokers.suspend', 'brokers.delete', 'brokers.export', 'brokers.reviews'],
            'brokers.settings' => ['brokers.settings'],
            'brokers.plans.manage' => ['brokers.plans'],
            'finance.view' => ['payments.view', 'plans.view'],
            'finance.manage' => ['payments.view', 'payments.refund', 'payments.export', 'payments.manage', 'plans.manage', 'broker_plans.manage'],
            'support.view' => ['support.view', 'enquiries.view', 'complaints.view', 'alerts.view', 'subscribers.view'],
            'support.manage' => ['support.view', 'support.manage', 'support.broadcast', 'enquiries.manage', 'complaints.manage', 'alerts.manage', 'subscribers.manage'],
            'content.view' => ['content.view', 'blogs.view', 'cms.view', 'faq.view'],
            'content.manage' => ['content.view', 'content.manage', 'blogs.manage', 'cms.manage', 'faq.manage'],
            'reports.view' => ['reports.view', 'analytics.view'],
            'reports.manage' => ['reports.view', 'reports.manage', 'analytics.manage'],
            'settings.manage' => ['settings.view', 'settings.edit', 'settings.general', 'settings.features', 'settings.payment', 'settings.maintenance', 'settings.security'],
            'staff.manage' => ['staff.view', 'staff.create', 'staff.edit', 'staff.delete', 'roles.manage', 'staff.assign'],
            'activity.view' => ['activity.view'],
            'data.backup' => ['data.backup'],
        ];

        foreach ($permissions as $held) {
            if (isset($legacyMap[$held]) && in_array($permission, $legacyMap[$held], true)) {
                return true;
            }
        }

        // Reverse check: if user holds specific granular permission and code checks coarse module view
        if ($permission === 'listings.view' && (in_array('properties.view', $permissions, true) || in_array('colonies.view', $permissions, true))) return true;
        if ($permission === 'people.view' && (in_array('users.view', $permissions, true) || in_array('owners.view', $permissions, true))) return true;
        if ($permission === 'finance.view' && in_array('payments.view', $permissions, true)) return true;
        if ($permission === 'support.view' && in_array('support.view', $permissions, true)) return true;

        return false;
    }

    public function staffAssignments()
    {
        return $this->hasMany(StaffAssignment::class);
    }

    public function assignedCities(): array
    {
        return $this->staffAssignments()->where('scope_type', 'city')->pluck('scope_value')->toArray();
    }

    public function assignedColonyIds(): array
    {
        return $this->staffAssignments()->where('scope_type', 'colony')->pluck('scope_value')->map(fn ($id) => (int) $id)->toArray();
    }

    public function assignedBrokerIds(): array
    {
        return $this->staffAssignments()->where('scope_type', 'broker')->pluck('scope_value')->map(fn ($id) => (int) $id)->toArray();
    }

    public function assignedTasks()
    {
        return $this->hasMany(AdminTask::class, 'assigned_to');
    }

    public function createdTasks()
    {
        return $this->hasMany(AdminTask::class, 'assigned_by');
    }

    public function loginHistories()
    {
        return $this->hasMany(AdminLoginHistory::class);
    }

    public function hasInWishlist($roomId)
    {
        return $this->wishlists()->where('room_id', $roomId)->exists();
    }

    public function socialAccounts()
    {
        return $this->hasMany(SocialAccount::class);
    }

    public function brokerProperties()
    {
        return $this->hasMany(Room::class, 'broker_id');
    }

    public function brokerRooms()
    {
        return $this->brokerProperties();
    }

    public function brokerSubscription()
    {
        return $this->hasOne(BrokerSubscription::class, 'broker_id')->where('status', 'active')->latest();
    }

    public function brokerSubscriptions()
    {
        return $this->hasMany(BrokerSubscription::class, 'broker_id');
    }

    public function brokerListingCredits()
    {
        return $this->hasMany(BrokerListingCredit::class, 'broker_id');
    }

    public function brokerPayments()
    {
        return $this->hasMany(BrokerPayment::class, 'broker_id');
    }

    public function brokerTransactions()
    {
        return $this->hasMany(BrokerTransaction::class, 'broker_id');
    }

    public function brokerWallet()
    {
        return $this->hasOne(BrokerWallet::class, 'broker_id');
    }

    public function brokerRanking()
    {
        return $this->hasOne(BrokerRanking::class, 'broker_id');
    }

    public function isBroker(): bool
    {
        return $this->role === 'broker';
    }

    public function getBrokerVerificationStatusAttribute($value)
    {
        return $value ?: ($this->attributes['broker_verification_status'] ?? 'pending');
    }

    public function brokerReviews()
    {
        return $this->hasMany(BrokerReview::class, 'broker_id');
    }

    public function approvedBrokerReviews()
    {
        return $this->brokerReviews()->where('status', 'approved')->latest();
    }

    public function recalculateBrokerRating(): void
    {
        $approved = $this->brokerReviews()->where('status', 'approved');
        $count = $approved->count();
        $avg = $count > 0 ? round((float) $approved->avg('rating'), 2) : 5.00;

        $this->updateQuietly([
            'broker_rating' => $avg,
            'broker_reviews_count' => $count,
        ]);
    }

    /**
     * Automatically reset any featured agencies whose spotlight duration has expired.
     */
    public static function cleanupExpiredFeaturedAgencies(): int
    {
        return static::where('role', 'broker')
            ->where('is_featured_agency', true)
            ->whereNotNull('featured_agency_expires_at')
            ->where('featured_agency_expires_at', '<=', now())
            ->update([
                'is_featured_agency' => false,
                'featured_agency_expires_at' => null,
            ]);
    }
}

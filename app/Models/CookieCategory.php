<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class CookieCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'name',
        'description',
        'is_essential',
        'is_enabled',
        'sort_order',
    ];

    protected $casts = [
        'is_essential' => 'boolean',
        'is_enabled' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function cookies(): HasMany
    {
        return $this->hasMany(CookieEntry::class)->orderBy('sort_order')->orderBy('name');
    }

    public function activeCookies(): HasMany
    {
        return $this->hasMany(CookieEntry::class)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name');
    }

    public static function clearCache(): void
    {
        Cache::forget('cookie_management.public_config');
    }

    public static function publicConfig(): array
    {
        return Cache::remember('cookie_management.public_config', 300, function () {
            $categories = collect();

            if (Schema::hasTable('cookie_categories')) {
                $query = static::query()->orderBy('sort_order')->orderBy('id');
                if (Schema::hasTable('cookie_entries')) {
                    $query->with('activeCookies');
                }
                $categories = $query->get();
            }

            if ($categories->isEmpty()) {
                $categories = collect([
                    (object) [
                        'key' => 'essential',
                        'name' => 'Essential Cookies',
                        'description' => 'Required for login, CSRF security, session management, and saving your cookie choice.',
                        'is_essential' => true,
                        'is_enabled' => true,
                        'activeCookies' => collect(),
                    ],
                    (object) [
                        'key' => 'functional',
                        'name' => 'Functional Cookies',
                        'description' => 'Remembers your preferred city, filters, and interface preferences.',
                        'is_essential' => false,
                        'is_enabled' => true,
                        'activeCookies' => collect(),
                    ],
                    (object) [
                        'key' => 'analytics',
                        'name' => 'Analytics Cookies',
                        'description' => 'Helps us understand property views, searches, and overall site performance.',
                        'is_essential' => false,
                        'is_enabled' => true,
                        'activeCookies' => collect(),
                    ],
                    (object) [
                        'key' => 'marketing',
                        'name' => 'Marketing Cookies',
                        'description' => 'Used for ad measurement and conversion tracking when explicitly permitted.',
                        'is_essential' => false,
                        'is_enabled' => true,
                        'activeCookies' => collect(),
                    ],
                ]);
            }

            $policyUrl = trim((string) Setting::get('cookie_policy_url', '/cookie-policy'));
            if ($policyUrl === '') {
                $policyUrl = '/cookie-policy';
            }
            if (!str_starts_with($policyUrl, 'http://') && !str_starts_with($policyUrl, 'https://')) {
                $policyUrl = url($policyUrl);
            }

            $consentDays = max(1, min(730, (int) Setting::get('cookie_consent_days', 180)));

            return [
                'enabled' => Setting::get('cookie_consent_enabled', '1') === '1',
                'heading' => Setting::get('cookie_banner_heading', 'Your Privacy & Cookie Preferences'),
                'description' => Setting::get(
                    'cookie_banner_description',
                    'We use essential cookies to keep this site secure and working. Optional functional, analytics, and marketing cookies are only activated with your explicit consent.'
                ),
                'accept_text' => Setting::get('cookie_accept_text', 'Accept All'),
                'reject_text' => Setting::get('cookie_reject_text', 'Reject Non-Essential'),
                'customize_text' => Setting::get('cookie_customize_text', 'Customize Preferences'),
                'save_text' => Setting::get('cookie_save_text', 'Save My Preferences'),
                'policy_url' => $policyUrl,
                'consent_days' => $consentDays,
                'policy_version' => trim((string) Setting::get('cookie_policy_version', '1.0')) ?: '1.0',
                'policy_updated_at' => Setting::get('cookie_policy_updated_at', now()->toDateString()),
                'categories' => $categories,
            ];
        });
    }

    protected static function booted(): void
    {
        static::saved(fn () => static::clearCache());
        static::deleted(fn () => static::clearCache());
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class Setting extends Model
{
    public const CACHE_KEY = 'settings.all';
    public const CACHE_TTL = 3600; // 1 hour

    public const THEME_DEFAULTS = [
        'primary_color'    => '#14181F', // Deep Charcoal (Dark surfaces, headings, footer)
        'secondary_color'  => '#C8A45D', // Champagne Gold (Buttons, active links, highlights)
        'theme_bg_primary' => '#FAF9F6', // Warm Alabaster (Main page background)
    ];

    public const THEME_TOKEN_MAP = [
        'primary_color'    => ['label' => 'Primary Dark Color', 'hint' => 'Headers, Trust band, CTA banner, Footer & Headings', 'css' => '--dark-primary'],
        'secondary_color'  => ['label' => 'Accent Color', 'hint' => 'Buttons, Active tabs, Icons, Prices & Highlights', 'css' => '--accent-gold'],
        'theme_bg_primary' => ['label' => 'Page Background', 'hint' => 'Main canvas background & text on dark sections', 'css' => '--bg-primary'],
    ];

    public const THEME_PRESETS = [
        'default_luxury_gold' => [
            'label' => 'Default Luxury Gold',
            'colors' => [
                'primary_color'    => '#14181F',
                'secondary_color'  => '#C8A45D',
                'theme_bg_primary' => '#FAF9F6',
            ],
        ],
        'royal_emerald' => [
            'label' => 'Royal Emerald',
            'colors' => [
                'primary_color'    => '#0E241C',
                'secondary_color'  => '#1F7A5A',
                'theme_bg_primary' => '#F7FAF8',
            ],
        ],
        'midnight_navy_gold' => [
            'label' => 'Midnight Navy & Gold',
            'colors' => [
                'primary_color'    => '#0F1D32',
                'secondary_color'  => '#D4AF6A',
                'theme_bg_primary' => '#F6F3EC',
            ],
        ],
    ];

    public static function themePalette(): array
    {
        $palette = [];
        foreach (self::THEME_DEFAULTS as $key => $default) {
            $val = trim((string) self::get($key, $default));
            $palette[$key] = preg_match('/^#[0-9A-Fa-f]{6}$/', $val) ? strtoupper($val) : $default;
        }
        return $palette;
    }

    public static function hexToRgbArray(string $hex): array
    {
        $clean = ltrim(trim($hex), '#');
        if (strlen($clean) !== 6) {
            return [20, 24, 31];
        }
        return sscanf($clean, '%02x%02x%02x') ?: [20, 24, 31];
    }

    public static function hexToRgbString(string $hex): string
    {
        return implode(',', self::hexToRgbArray($hex));
    }

    public static function mixHex(string $hexA, string $hexB, float $weightB = 0.5): string
    {
        $a = self::hexToRgbArray($hexA);
        $b = self::hexToRgbArray($hexB);
        $w = max(0.0, min(1.0, $weightB));
        $r = (int) round($a[0] * (1 - $w) + $b[0] * $w);
        $g = (int) round($a[1] * (1 - $w) + $b[1] * $w);
        $bl = (int) round($a[2] * (1 - $w) + $b[2] * $w);
        return sprintf('#%02X%02X%02X', $r, $g, $bl);
    }

    public static function themeCssVariables(): string
    {
        $c = self::themePalette();
        $primary = $c['primary_color'];
        $accent  = $c['secondary_color'];
        $bg      = $c['theme_bg_primary'];

        // Auto-derive harmonious companion shades from the 3 master colors
        $darkSecondary  = self::mixHex($primary, '#FFFFFF', 0.08);
        $accentHover    = self::mixHex($accent, '#000000', 0.12);
        $textSecondary  = self::mixHex($primary, $bg, 0.36);
        $borderSubtle   = self::mixHex($bg, $primary, 0.10);
        $surfaceCard    = '#FFFFFF';
        $verifiedText   = '#2F6F4E';
        $verifiedBg     = '#EBF5EF';

        $primaryRgb = self::hexToRgbString($primary);
        $accentRgb  = self::hexToRgbString($accent);

        return ":root {\n"
            . "    --dark-primary: {$primary};\n"
            . "    --dark-secondary: {$darkSecondary};\n"
            . "    --dark-primary-rgb: {$primaryRgb};\n"
            . "    --accent-gold: {$accent};\n"
            . "    --accent-gold-hover: {$accentHover};\n"
            . "    --accent-gold-rgb: {$accentRgb};\n"
            . "    --bg-primary: {$bg};\n"
            . "    --surface-secondary: {$surfaceCard};\n"
            . "    --text-primary: {$primary};\n"
            . "    --text-secondary: {$textSecondary};\n"
            . "    --text-on-dark: {$bg};\n"
            . "    --border-subtle: {$borderSubtle};\n"
            . "    --status-verified-text: {$verifiedText};\n"
            . "    --status-verified-bg: {$verifiedBg};\n"
            . "    --apna-bg: {$bg};\n"
            . "    --apna-surface: {$surfaceCard};\n"
            . "    --apna-primary: {$primary};\n"
            . "    --apna-primary-hover: {$darkSecondary};\n"
            . "    --apna-primary-rgb: {$primaryRgb};\n"
            . "    --apna-gold: {$accent};\n"
            . "    --apna-gold-hover: {$accentHover};\n"
            . "    --apna-gold-rgb: {$accentRgb};\n"
            . "    --apna-text: {$primary};\n"
            . "    --apna-text-muted: {$textSecondary};\n"
            . "    --apna-text-on-dark: {$bg};\n"
            . "    --apna-border: {$borderSubtle};\n"
            . "    --apna-success: {$verifiedText};\n"
            . "    --apna-success-bg: {$verifiedBg};\n"
            . "    --primary: {$primary};\n"
            . "    --primary-dark: {$darkSecondary};\n"
            . "    --primary-rgb: {$primaryRgb};\n"
            . "    --secondary: {$accent};\n"
            . "    --secondary-rgb: {$accentRgb};\n"
            . "    --accent: {$accent};\n"
            . "    --admin-primary: {$primary};\n"
            . "    --admin-primary-rgb: {$primaryRgb};\n"
            . "    --admin-accent: {$accent};\n"
            . "    --admin-accent-rgb: {$accentRgb};\n"
            . "    --owner-primary: {$primary};\n"
            . "    --owner-primary-rgb: {$primaryRgb};\n"
            . "}";
    }

    public const SECRET_KEYS = [
        'mail_password',
        'razorpay_secret',
        'razorpay_webhook_secret',
        'google_maps_api_key',
        'firebase_server_key',
        'firebase_service_account_json',
        'sms_api_key',
        'google_client_secret',
        'facebook_client_secret',
    ];

    protected $fillable = [
        'key',
        'value',
        'type',
        'group',
        'description',
    ];

    public function getValueAttribute($value)
    {
        if (! in_array($this->key, self::SECRET_KEYS, true) || $value === null || $value === '') {
            return $value;
        }

        try {
            return Crypt::decryptString($value);
        } catch (DecryptException) {
            // Existing installations may still contain legacy plaintext. It is
            // encrypted automatically the next time the setting is saved.
            return $value;
        }
    }

    public function setValueAttribute($value): void
    {
        if (! in_array($this->key, self::SECRET_KEYS, true) || $value === null || $value === '') {
            $this->attributes['value'] = $value;
            return;
        }

        try {
            Crypt::decryptString((string) $value);
            $this->attributes['value'] = $value;
        } catch (DecryptException) {
            $this->attributes['value'] = Crypt::encryptString((string) $value);
        }
    }

    protected static function booted()
    {
        static::saved(function () {
            self::clearCache();
        });

        static::deleted(function () {
            self::clearCache();
        });
    }

    /**
     * Get setting value by key
     */
    public static function get($key, $default = null)
    {
        try {
            $settings = Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
                return self::all(['key', 'value'])->mapWithKeys(fn ($setting) => [$setting->key => $setting->value])->toArray();
            });

            return $settings[$key] ?? $default;
        } catch (\Throwable) {
            return $default;
        }
    }

    public static function mediaUrl(?string $path, string $default = ''): string
    {
        if (! $path) {
            return $default !== '' ? asset($default) : '';
        }

        if (preg_match('/^https?:\/\//', $path)) {
            return $path;
        }

        $path = ltrim(trim($path), '/');
        if (str_starts_with($path, 'storage/')) {
            $path = substr($path, strlen('storage/'));
        }

        return asset('storage/' . $path);
    }

    /**
     * Clear settings cache
     */
    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
        app(\App\Services\CacheMaintenanceService::class)->invalidatePublicContentCaches();
    }

    public static function isEnabled(string $key, bool $default = true): bool
    {
        $value = self::get($key, $default ? '1' : '0');

        if (is_bool($value)) {
            return $value;
        }

        if (is_int($value)) {
            return $value === 1;
        }

        if (is_string($value)) {
            $normalized = strtolower(trim($value));

            if ($normalized === '') {
                return $default;
            }

            if (in_array($normalized, ['1', 'true', 'yes', 'on'], true)) {
                return true;
            }

            if (in_array($normalized, ['0', 'false', 'no', 'off'], true)) {
                return false;
            }
        }

        return filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? (bool) $value;
    }

    public static function isRentEnabled(): bool
    {
        return self::isEnabled('module_rent_enabled', true);
    }

    public static function isSellEnabled(): bool
    {
        return self::isEnabled('module_sell_enabled', true);
    }

    public static function isColoniesEnabled(): bool
    {
        return self::isEnabled('module_colonies_enabled', true);
    }

    public static function isColonyOwnerModuleEnabled(): bool
    {
        return self::isEnabled('colony_owner_module_enabled', true);
    }

    public static function isOwnerModuleEnabled(): bool
    {
        return self::isEnabled('owner_module_enabled', true);
    }

    public static function isBrokerModuleEnabled(): bool
    {
        return self::isEnabled('broker_module_enabled', true)
            && \App\Models\BrokerSetting::isEnabled('broker_module_enabled', true);
    }

    public static function isUserPanelEnabled(): bool
    {
        return self::isEnabled('user_panel_enabled', true);
    }

    public static function isBrokerApprovalEnabled(): bool
    {
        return self::isBrokerModuleEnabled()
            && \App\Models\BrokerSetting::isEnabled('broker_verification_enabled', true);
    }

    public static function areNewListingsEnabled(): bool
    {
        return self::isEnabled('new_listings_enabled', true);
    }

    public static function isPropertyEnquiryEnabled(): bool
    {
        return self::isEnabled('property_enquiry_enabled', true);
    }

    public static function isContactUnlockEnabled(): bool
    {
        return self::isEnabled('payments_enabled', true)
            && self::isEnabled('contact_unlock_enabled', true);
    }

    public static function isSubscriptionEnabled(): bool
    {
        return self::isEnabled('payments_enabled', true)
            && self::isEnabled('subscription_enabled', true);
    }

    /**
     * Set setting value
     */
    public static function set($key, $value, ?string $reason = null)
    {
        if (!Schema::hasTable('settings')) {
            return null;
        }

        $existing = self::where('key', $key)->first();
        $oldVal = $existing?->value;

        $result = self::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );

        self::clearCache();

        if (Schema::hasTable('admin_settings_histories') && (string) $oldVal !== (string) $value) {
            $isSecret = in_array($key, self::SECRET_KEYS, true);
            \App\Models\AdminSettingHistory::create([
                'setting_key' => $key,
                'old_value' => $isSecret ? '[CONFIDENTIAL]' : (is_string($oldVal) ? mb_substr($oldVal, 0, 500) : (string)$oldVal),
                'new_value' => $isSecret ? '[CONFIDENTIAL]' : (is_string($value) ? mb_substr($value, 0, 500) : (string)$value),
                'changed_by' => auth()->id(),
                'ip_address' => request()?->ip(),
                'user_agent' => mb_substr((string) request()?->userAgent(), 0, 500),
                'reason' => $reason ?: request()?->input('change_reason', 'Updated from Admin Panel'),
            ]);
        }

        return $result;
    }

    /**
     * Get all settings by group
     */
    public static function getByGroup($group)
    {
        return self::where('group', $group)->get();
    }

    /**
     * Dynamically apply mail settings from the database to Laravel's configuration
     */
    public static function setMailConfig()
    {
        $host = trim(self::get('mail_host', ''));
        $port = self::get('mail_port', 587);
        $username = trim(self::get('mail_username', ''));
        $password = trim(self::get('mail_password', ''));
        $contactEmail = trim((string) self::get('contact_email', ''));
        $from_address = (!empty($contactEmail) && $contactEmail !== 'hello@example.com') ? $contactEmail : ($username ?: 'hello@example.com');
        $from_name = self::get('website_name', config('app.name', 'ApnaNest'));

        if ($host && $username && $password) {
            config([
                'mail.mailers.smtp.host' => $host,
                'mail.mailers.smtp.port' => $port,
                'mail.mailers.smtp.username' => $username,
                'mail.mailers.smtp.password' => $password,
                'mail.mailers.smtp.encryption' => ($port == 465) ? 'ssl' : 'tls',
                'mail.from.address' => $from_address,
                'mail.from.name' => $from_name,
                'mail.default' => 'smtp',
            ]);
        }
    }
}


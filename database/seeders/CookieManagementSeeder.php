<?php

namespace Database\Seeders;

use App\Models\CookieCategory;
use App\Models\CookieEntry;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class CookieManagementSeeder extends Seeder
{
    public function run(): void
    {
        $siteName = Setting::get('website_name', 'ApnaNest');

        $defaults = [
            'cookie_consent_enabled' => '1',
            'cookie_banner_heading' => 'Your Privacy & Cookie Preferences',
            'cookie_banner_description' => 'We use essential cookies to keep this site secure and working. Optional functional, analytics, and marketing cookies are only activated with your explicit consent.',
            'cookie_accept_text' => 'Accept All',
            'cookie_reject_text' => 'Reject Non-Essential',
            'cookie_customize_text' => 'Customize Preferences',
            'cookie_save_text' => 'Save My Preferences',
            'cookie_policy_url' => '/cookie-policy',
            'cookie_consent_days' => '180',
            'cookie_policy_version' => '1.0',
            'cookie_policy_updated_at' => now()->toDateString(),
            'cookie_policy_intro' => "This Cookie Policy explains how {$siteName} uses cookies and similar browser storage technologies when you visit our website, browse rental or sale listings, or interact with our services.",
        ];

        foreach ($defaults as $key => $value) {
            if (Setting::get($key) === null) {
                Setting::set($key, $value);
            }
        }

        $categories = [
            [
                'key' => 'essential',
                'name' => 'Essential Cookies',
                'description' => 'Strictly necessary for core website security, authentication sessions, CSRF protection, and storing your cookie consent choice. These cannot be disabled.',
                'is_essential' => true,
                'is_enabled' => true,
                'sort_order' => 1,
                'cookies' => [
                    ['name' => config('session.cookie', 'laravel_session'), 'provider' => $siteName, 'purpose' => 'Maintains your authenticated session and browsing state across page requests.', 'duration' => 'Session / ' . config('session.lifetime', 120) . ' min'],
                    ['name' => 'XSRF-TOKEN', 'provider' => $siteName, 'purpose' => 'Protects forms and API requests against Cross-Site Request Forgery (CSRF) attacks.', 'duration' => 'Session'],
                    ['name' => 'apnanest_cookie_consent', 'provider' => $siteName, 'purpose' => 'Stores your selected cookie preferences, policy version, and expiration timestamp.', 'duration' => '180 days'],
                ],
            ],
            [
                'key' => 'functional',
                'name' => 'Functional Cookies',
                'description' => 'Enables enhanced functionality and personalization such as remembering your selected city and display preferences.',
                'is_essential' => false,
                'is_enabled' => true,
                'sort_order' => 2,
                'cookies' => [
                    ['name' => 'user_city', 'provider' => $siteName, 'purpose' => 'Remembers your selected operational city for relevant property results.', 'duration' => 'Session / 30 days'],
                    ['name' => 'apnanest_recent_rooms', 'provider' => $siteName, 'purpose' => 'Stores recently viewed properties in your browser local storage for quick revisiting.', 'duration' => 'Persistent (browser storage)'],
                ],
            ],
            [
                'key' => 'analytics',
                'name' => 'Analytics Cookies',
                'description' => 'Helps us understand how visitors discover listings, use search filters, and interact with pages so we can improve performance and usability.',
                'is_essential' => false,
                'is_enabled' => true,
                'sort_order' => 3,
                'cookies' => [
                    ['name' => '_ga', 'provider' => 'Google Analytics (GA4)', 'purpose' => 'Distinguishes unique visitors to measure aggregated site traffic and usage.', 'duration' => 'Up to 2 years'],
                    ['name' => '_ga_*', 'provider' => 'Google Analytics (GA4)', 'purpose' => 'Persists session state for Google Analytics 4 reporting (loaded only after consent).', 'duration' => 'Up to 2 years'],
                ],
            ],
            [
                'key' => 'marketing',
                'name' => 'Marketing Cookies',
                'description' => 'Used to measure advertising campaign conversions and display relevant promotions only when you explicitly consent.',
                'is_essential' => false,
                'is_enabled' => true,
                'sort_order' => 4,
                'cookies' => [
                    ['name' => '_fbp', 'provider' => 'Meta Pixel', 'purpose' => 'Measures ad delivery and conversion events (loaded only if configured and consented).', 'duration' => '90 days'],
                    ['name' => '_gcl_au', 'provider' => 'Google Ads', 'purpose' => 'Stores ad conversion attribution information (loaded only if configured and consented).', 'duration' => '90 days'],
                ],
            ],
            [
                'key' => 'performance',
                'name' => 'Performance Cookies',
                'description' => 'Measures page load speed, error rates, and reliability so we can keep the marketplace fast and responsive.',
                'is_essential' => false,
                'is_enabled' => true,
                'sort_order' => 5,
                'cookies' => [
                    ['name' => 'apnanest_perf_metrics', 'provider' => $siteName, 'purpose' => 'Optional client-side timing metric flag for Core Web Vitals diagnostics.', 'duration' => 'Session'],
                ],
            ],
        ];

        foreach ($categories as $catData) {
            $cookieList = $catData['cookies'];
            unset($catData['cookies']);

            $category = CookieCategory::firstOrCreate(
                ['key' => $catData['key']],
                $catData
            );

            foreach ($cookieList as $idx => $cookieData) {
                CookieEntry::firstOrCreate(
                    [
                        'cookie_category_id' => $category->id,
                        'name' => $cookieData['name'],
                    ],
                    array_merge($cookieData, [
                        'is_active' => true,
                        'sort_order' => $idx + 1,
                    ])
                );
            }
        }

        CookieCategory::clearCache();
    }
}

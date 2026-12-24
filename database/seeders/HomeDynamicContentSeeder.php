<?php

namespace Database\Seeders;

use App\Models\HomeFeature;
use App\Models\HowItWorksItem;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class HomeDynamicContentSeeder extends Seeder
{
    public function run(): void
    {
        $siteName = Setting::get('website_name', 'ApnaNest');

        // 1. FAQs (/admin/pages/faq -> settings.faq_content)
        if (empty(json_decode((string) Setting::get('faq_content', '[]'), true))) {
            Setting::set('faq_content', json_encode([
                [
                    'question' => 'How do I schedule a property visit?',
                    'answer' => 'Open any listing, unlock or send a direct enquiry, and coordinate your preferred visit time directly with the host.',
                ],
                [
                    'question' => 'Are utilities included in the monthly rent?',
                    'answer' => 'Utility inclusion varies by property. Check the property description and amenities section or confirm during your visit.',
                ],
                [
                    'question' => 'Should I pay advance money before visiting?',
                    'answer' => 'Never pay any token money, visit charges, or deposit before physically inspecting the property.',
                ],
                [
                    'question' => 'How is property verification handled?',
                    'answer' => 'Listings go through manual review for accurate rent, location, photos, and availability before appearing live.',
                ],
            ]));
        }

        // 2. Hero Trust Items & Bottom CTA & Budget Headings (settings)
        $settingDefaults = [
            'home_hero_trust_items' => "100% Verified Properties\nZero Hidden Fees\nDirect Owner Contact",
            'home_budget_title' => 'Shop by your monthly budget',
            'home_budget_subtitle' => 'Find properties in your ideal price tier',
            'home_hiw_title' => 'How it works in 3 simple steps',
            'home_faq_title' => 'Frequently asked questions',
            'home_cta_title' => 'Ready to find your next home',
            'home_cta_subtitle' => "Discover curated living spaces on {$siteName} with honest details, real photos, and direct enquiries.",
            'home_cta_primary_text' => 'Explore Rentals',
            'home_cta_secondary_text' => 'Explore on Map',
            'home_why_enabled' => '1',
            'home_why_title' => 'Built for stress-free moving',
            'home_why_subtitle' => 'Transparent, direct, and verified renting without broker spam.',
        ];
        foreach ($settingDefaults as $key => $value) {
            if (Setting::get($key) === null) {
                Setting::set($key, $value);
            }
        }

        // 3. How It Works Steps (/admin/how-it-works -> how_it_works_items)
        if (HowItWorksItem::where('group', 'seeker_step')->count() === 0) {
            $steps = [
                [
                    'group' => 'seeker_step',
                    'title' => 'Browse Curated Homes',
                    'description' => 'Explore verified rentals matching your criteria.',
                    'icon' => 'fa-magnifying-glass',
                    'badge' => '01',
                    'sort_order' => 1,
                    'is_active' => true,
                ],
                [
                    'group' => 'seeker_step',
                    'title' => 'Inspect & Shortlist',
                    'description' => 'Compare amenities, localities, and real photos easily.',
                    'icon' => 'fa-list-check',
                    'badge' => '02',
                    'sort_order' => 2,
                    'is_active' => true,
                ],
                [
                    'group' => 'seeker_step',
                    'title' => 'Move in Stress-Free',
                    'description' => 'Connect directly with verified hosts and finalize smoothly.',
                    'icon' => 'fa-key',
                    'badge' => '03',
                    'sort_order' => 3,
                    'is_active' => true,
                ],
            ];
            foreach ($steps as $step) {
                HowItWorksItem::create($step);
            }
        }

        // 4. Why Choose Us / Trust Features (/admin/home-features -> home_features)
        if (HomeFeature::count() === 0) {
            $features = [
                [
                    'title' => '100% Verified',
                    'description' => 'Ground-checked listings with real photos.',
                    'icon' => 'fa-shield-halved',
                    'sort_order' => 1,
                    'is_active' => true,
                ],
                [
                    'title' => 'Zero Brokerage',
                    'description' => 'Connect directly and skip commissions.',
                    'icon' => 'fa-handshake-slash',
                    'sort_order' => 2,
                    'is_active' => true,
                ],
                [
                    'title' => 'Private & Safe',
                    'description' => 'Verified contacts with zero spam calls.',
                    'icon' => 'fa-lock',
                    'sort_order' => 3,
                    'is_active' => true,
                ],
                [
                    'title' => 'Local Support',
                    'description' => 'Dedicated help whenever you need it.',
                    'icon' => 'fa-headset',
                    'sort_order' => 4,
                    'is_active' => true,
                ],
            ];
            foreach ($features as $feature) {
                HomeFeature::create($feature);
            }
        }

        Cache::forget('home.hiw_items');
        Cache::forget('home.home_features');
    }
}

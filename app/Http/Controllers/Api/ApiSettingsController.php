<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseApiController;
use App\Models\Setting;

class ApiSettingsController extends BaseApiController
{
    /**
     * Get global app settings
     */
    public function index()
    {
        $settings = [
            'website_name' => Setting::get('website_name', 'RoomRental'),
            'website_logo' => asset('storage/' . Setting::get('website_logo', 'logo.png')),
            'contact_email' => Setting::get('contact_email', ''),
            'contact_phone' => Setting::get('contact_phone', ''),
            'currency_symbol' => '₹',
            'razorpay_key' => Setting::get('razorpay_key', ''),
            'app_download' => [
                'play_store_url' => Setting::get('play_store_url', ''),
                'app_store_url' => Setting::get('app_store_url', ''),
                'is_available' => filled(Setting::get('play_store_url')) || filled(Setting::get('app_store_url')),
            ],
            'social_links' => [
                'facebook' => Setting::get('facebook_url', ''),
                'instagram' => Setting::get('instagram_url', ''),
                'twitter' => Setting::get('twitter_url', ''),
                'youtube' => Setting::get('youtube_url', ''),
            ],
            'fees' => [
                'unlock_fee_enabled' => filter_var(Setting::get('unlock_fee_enabled', '0'), FILTER_VALIDATE_BOOLEAN),
                'listing_fee_enabled' => filter_var(Setting::get('listing_fee_enabled', '0'), FILTER_VALIDATE_BOOLEAN),
                'unlock_fee' => filter_var(Setting::get('unlock_fee_enabled', '0'), FILTER_VALIDATE_BOOLEAN)
                    ? (float) Setting::get('unlock_fee', 49) : 0,
                'listing_fee' => filter_var(Setting::get('listing_fee_enabled', '0'), FILTER_VALIDATE_BOOLEAN)
                    ? (float) Setting::get('listing_fee', 199) : 0,
                'configured_unlock_fee' => (float) Setting::get('unlock_fee', 49),
                'configured_listing_fee' => (float) Setting::get('listing_fee', 199),
                'featured_fee' => (float) Setting::get('featured_fee', 99),
            ],
            'module_availability' => [
                'maintenance_mode' => filter_var(Setting::get('maintenance_mode', '0'), FILTER_VALIDATE_BOOLEAN),
                'registration_enabled' => filter_var(Setting::get('registration_enabled', '1'), FILTER_VALIDATE_BOOLEAN),
                'login_enabled' => filter_var(Setting::get('login_enabled', '1'), FILTER_VALIDATE_BOOLEAN),
                'guest_access_enabled' => filter_var(Setting::get('guest_access_enabled', '1'), FILTER_VALIDATE_BOOLEAN),
                'new_listings_enabled' => filter_var(Setting::get('new_listings_enabled', '1'), FILTER_VALIDATE_BOOLEAN),
                'property_listing_enabled' => filter_var(Setting::get('property_listing_enabled', '1'), FILTER_VALIDATE_BOOLEAN),
                'property_enquiry_enabled' => filter_var(Setting::get('property_enquiry_enabled', '1'), FILTER_VALIDATE_BOOLEAN),
                'contact_unlock_enabled' => Setting::isContactUnlockEnabled(),
                'subscription_enabled' => Setting::isSubscriptionEnabled(),
                'payments_enabled' => filter_var(Setting::get('payments_enabled', '1'), FILTER_VALIDATE_BOOLEAN),
                'owner_panel_enabled' => Setting::isOwnerModuleEnabled(), // Legacy API alias; Owner Module is the single source of truth.
                'owner_module_enabled' => Setting::isOwnerModuleEnabled(),
                'user_panel_enabled' => filter_var(Setting::get('user_panel_enabled', '1'), FILTER_VALIDATE_BOOLEAN),
                'broker_module_enabled' => \App\Models\BrokerSetting::isEnabled('broker_module_enabled', true),
                'wallet_enabled' => filter_var(Setting::get('wallet_enabled', '1'), FILTER_VALIDATE_BOOLEAN),
                'referral_enabled' => filter_var(Setting::get('referral_enabled', '1'), FILTER_VALIDATE_BOOLEAN),
                'promo_enabled' => filter_var(Setting::get('promo_enabled', '1'), FILTER_VALIDATE_BOOLEAN),
                'subscriptions_enabled' => filter_var(Setting::get('payments_enabled', '1'), FILTER_VALIDATE_BOOLEAN),
                'google_login_enabled' => filter_var(Setting::get('google_login_enabled', '0'), FILTER_VALIDATE_BOOLEAN),
                'facebook_login_enabled' => filter_var(Setting::get('facebook_login_enabled', '0'), FILTER_VALIDATE_BOOLEAN),
                'module_rent_enabled' => Setting::isRentEnabled(),
                'module_sell_enabled' => Setting::isSellEnabled(),
                'module_colonies_enabled' => Setting::isColoniesEnabled(),
                'auto_approve_listings' => filter_var(Setting::get('auto_approve_listings', '0'), FILTER_VALIDATE_BOOLEAN),
                'mobile_api_enabled' => filter_var(Setting::get('mobile_api_enabled', '1'), FILTER_VALIDATE_BOOLEAN),
            ],
            'app_version' => [
                'min_version' => Setting::get('min_app_version', '1.0.0'),
                'latest_version' => Setting::get('latest_app_version', '1.0.0'),
                'force_update_enabled' => filter_var(Setting::get('force_update_enabled', '0'), FILTER_VALIDATE_BOOLEAN),
                'mobile_api_enabled' => filter_var(Setting::get('mobile_api_enabled', '1'), FILTER_VALIDATE_BOOLEAN),
            ],
            'broker' => [
                'module_enabled' => \App\Models\BrokerSetting::isEnabled('broker_module_enabled', true),
                'verification_enabled' => \App\Models\BrokerSetting::isEnabled('broker_verification_enabled', true),
                'listing_charges_enabled' => \App\Models\BrokerSetting::isEnabled('broker_listing_charges_enabled', false),
                'featured_enabled' => \App\Models\BrokerSetting::isEnabled('broker_featured_enabled', true),
                'per_listing_charge' => (float) \App\Models\BrokerSetting::get('broker_per_listing_charge', 99),
                'featured_charge' => (float) \App\Models\BrokerSetting::get('broker_featured_charge', 99),
                'free_listing_limit' => (int) \App\Models\BrokerSetting::get('broker_free_listing_limit', 0),
            ],
            'promo_modal' => [
                'enabled' => filter_var(Setting::get('promo_modal_enabled', '1'), FILTER_VALIDATE_BOOLEAN),
                'audience' => Setting::get('promo_modal_audience', 'all'),
                'type' => Setting::get('promo_modal_type', 'both'),
                'badge' => Setting::get('promo_modal_badge', 'Special Offer'),
                'title' => Setting::get('promo_modal_title', ''),
                'description' => Setting::get('promo_modal_description', ''),
                'btn_text' => Setting::get('promo_modal_btn_text', 'Explore Deals'),
                'btn_url' => Setting::get('promo_modal_btn_url', ''),
                'delay_seconds' => (int) Setting::get('promo_modal_delay', 5),
                'image_url' => Setting::get('promo_modal_image') ? asset('storage/' . Setting::get('promo_modal_image')) : null,
            ],
            'maintenance' => [
                'title' => Setting::get('maintenance_title', 'Website is currently under maintenance'),
                'message' => Setting::get('maintenance_message', 'We are improving your experience and will be back soon.'),
                'reopening_at' => Setting::get('maintenance_reopening_at'),
            ],
        ];

        return $this->sendSuccess($settings);
    }
}

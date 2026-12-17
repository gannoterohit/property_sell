<?php

namespace Tests\Feature;

use App\Http\Middleware\PlatformAvailability;
use App\Http\Resources\UserResource;
use App\Models\Offer;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Route as RoutingRoute;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class PlatformFeatureToggleTest extends TestCase
{
    public function test_legacy_access_settings_no_longer_block_registration_login_or_guest_routes(): void
    {
        Cache::put(Setting::CACHE_KEY, [
            'registration_enabled' => '0',
            'login_enabled' => '0',
            'guest_access_enabled' => '0',
        ]);

        foreach (['/register', '/login', '/'] as $path) {
            $request = Request::create($path, 'GET');
            $response = app(PlatformAvailability::class)->handle(
                $request,
                fn () => response('Route continued')
            );

            $this->assertSame('Route continued', $response->getContent(), $path);
        }
    }

    public function test_wallet_api_is_blocked_when_wallet_is_disabled(): void
    {
        Cache::put(Setting::CACHE_KEY, ['wallet_enabled' => '0']);
        $request = Request::create('/api/v1/wallet', 'GET');

        $response = app(PlatformAvailability::class)->handle(
            $request,
            fn () => response('Wallet route continued')
        );

        $this->assertSame(503, $response->getStatusCode());
    }

    public function test_wallet_api_remains_available_when_wallet_is_enabled(): void
    {
        Cache::put(Setting::CACHE_KEY, ['wallet_enabled' => '1']);
        $request = Request::create('/api/v1/wallet', 'GET');

        $response = app(PlatformAvailability::class)->handle(
            $request,
            fn () => response('Wallet route continued')
        );

        $this->assertSame('Wallet route continued', $response->getContent());
    }

    public function test_wallet_payment_method_is_blocked_when_wallet_is_disabled(): void
    {
        Cache::put(Setting::CACHE_KEY, ['wallet_enabled' => '0']);
        $request = Request::create('/api/v1/subscriptions/purchase', 'POST', [
            'payment_method' => 'wallet',
        ]);

        $response = app(PlatformAvailability::class)->handle(
            $request,
            fn () => response('Wallet payment continued')
        );

        $this->assertSame(503, $response->getStatusCode());
    }

    public function test_referral_api_is_blocked_when_referrals_are_disabled(): void
    {
        Cache::put(Setting::CACHE_KEY, ['referral_enabled' => '0']);
        $request = Request::create('/api/v1/referral-stats', 'GET');

        $response = app(PlatformAvailability::class)->handle(
            $request,
            fn () => response('Referral route continued')
        );

        $this->assertSame(503, $response->getStatusCode());
    }

    public function test_referral_api_remains_available_when_referrals_are_enabled(): void
    {
        Cache::put(Setting::CACHE_KEY, ['referral_enabled' => '1']);
        $request = Request::create('/api/v1/referral-stats', 'GET');

        $response = app(PlatformAvailability::class)->handle(
            $request,
            fn () => response('Referral route continued')
        );

        $this->assertSame('Referral route continued', $response->getContent());
    }

    public function test_disabling_new_listings_blocks_submissions_but_keeps_browsing_available(): void
    {
        Cache::put(Setting::CACHE_KEY, ['new_listings_enabled' => '0']);

        foreach ([
            Request::create('/api/v1/owner/rooms', 'POST'),
            Request::create('/api/v1/broker/rooms/drafts/save', 'POST'),
        ] as $request) {
            $response = app(PlatformAvailability::class)->handle(
                $request,
                fn () => response('Listing submission continued')
            );

            $this->assertSame(503, $response->getStatusCode());
        }

        $ownerCreateRoute = (new RoutingRoute('POST', '/owner/rooms', []))->name('owner.rooms.store');
        $ownerCreateRequest = Request::create('/owner/rooms', 'POST');
        $ownerCreateRequest->setRouteResolver(static fn () => $ownerCreateRoute);
        $ownerCreateResponse = app(PlatformAvailability::class)->handle(
            $ownerCreateRequest,
            fn () => response('Owner listing submission continued')
        );
        $this->assertSame(503, $ownerCreateResponse->getStatusCode());

        $adminCreateRoute = (new RoutingRoute('POST', '/admin/rooms/store', []))->name('admin.rooms.store');
        $adminCreateRequest = Request::create('/admin/rooms/store', 'POST');
        $adminCreateRequest->setRouteResolver(static fn () => $adminCreateRoute);
        $adminCreateResponse = app(PlatformAvailability::class)->handle(
            $adminCreateRequest,
            fn () => response('Admin listing submission continued')
        );
        $this->assertSame('Admin listing submission continued', $adminCreateResponse->getContent());

        $browseResponse = app(PlatformAvailability::class)->handle(
            Request::create('/api/v1/rooms', 'GET'),
            fn () => response('Property browsing continued')
        );

        $this->assertSame('Property browsing continued', $browseResponse->getContent());
    }

    public function test_disabling_property_enquiries_does_not_block_agency_reviews(): void
    {
        Cache::put(Setting::CACHE_KEY, ['property_enquiry_enabled' => '0']);

        $enquiryResponse = app(PlatformAvailability::class)->handle(
            Request::create('/api/v1/rooms/17/enquire', 'POST'),
            fn () => response('Property enquiry continued')
        );
        $this->assertSame(503, $enquiryResponse->getStatusCode());

        $agencyRoute = (new RoutingRoute('POST', '/agency/{user}/reviews', []))->name('agency.review.store');
        $agencyRequest = Request::create('/agency/17/reviews', 'POST');
        $agencyRequest->setRouteResolver(static fn () => $agencyRoute);
        $agencyResponse = app(PlatformAvailability::class)->handle(
            $agencyRequest,
            fn () => response('Agency review continued')
        );

        $this->assertSame('Agency review continued', $agencyResponse->getContent());
    }

    public function test_wallet_and_referral_fields_are_omitted_from_user_api_when_disabled(): void
    {
        Cache::put(Setting::CACHE_KEY, [
            'wallet_enabled' => '0',
            'referral_enabled' => '0',
        ]);

        $user = new User();
        $user->id = 1;
        $user->wallet_balance = 25;
        $user->referral_code = 'REF123';

        $data = (new UserResource($user))->toArray(Request::create('/api/v1/user'));

        $this->assertArrayNotHasKey('wallet_balance', $data);
        $this->assertArrayNotHasKey('referral_code', $data);
    }

    public function test_wallet_and_referral_fields_remain_available_when_enabled(): void
    {
        Cache::put(Setting::CACHE_KEY, [
            'wallet_enabled' => '1',
            'referral_enabled' => '1',
        ]);

        $user = new User();
        $user->id = 1;
        $user->wallet_balance = 25;
        $user->referral_code = 'REF123';

        $data = (new UserResource($user))->toArray(Request::create('/api/v1/user'));

        $this->assertSame(25.0, $data['wallet_balance']);
        $this->assertSame('REF123', $data['referral_code']);
    }

    public function test_coupon_model_rejects_redemption_when_promo_codes_are_disabled(): void
    {
        $offer = new class extends Offer {
            public function hasUserLimitLeft(int $userId): bool
            {
                return true;
            }
        };
        $offer->forceFill([
            'is_active' => true,
            'applicable_for' => 'all',
            'min_order_value' => 0,
        ]);

        Cache::put(Setting::CACHE_KEY, ['promo_enabled' => '0']);

        $this->assertFalse($offer->canBeUsedBy(1, 'user_plans', 100)['valid']);

        Cache::put(Setting::CACHE_KEY, ['promo_enabled' => '1']);

        $this->assertTrue($offer->canBeUsedBy(1, 'user_plans', 100)['valid']);
    }
}

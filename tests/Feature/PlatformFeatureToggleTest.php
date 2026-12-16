<?php

namespace Tests\Feature;

use App\Http\Middleware\PlatformAvailability;
use App\Http\Resources\UserResource;
use App\Models\Offer;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class PlatformFeatureToggleTest extends TestCase
{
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

    public function test_wallet_and_referral_fields_are_omitted_from_user_api_when_disabled(): void
    {
        Cache::put(Setting::CACHE_KEY, [
            'wallet_enabled' => '0',
            'referral_enabled' => '0',
        ]);

        $user = new User();
        $user->id = 1;
        $user->wallet = 10;
        $user->wallet_balance = 25;
        $user->referral_code = 'REF123';

        $data = (new UserResource($user))->toArray(Request::create('/api/v1/user'));

        $this->assertArrayNotHasKey('wallet_points', $data);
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
        $user->wallet = 10;
        $user->wallet_balance = 25;
        $user->referral_code = 'REF123';

        $data = (new UserResource($user))->toArray(Request::create('/api/v1/user'));

        $this->assertSame(10.0, $data['wallet_points']);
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

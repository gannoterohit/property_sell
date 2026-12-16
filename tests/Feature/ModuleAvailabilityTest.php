<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\BrokerSetting;
use App\Models\User;
use App\Http\Middleware\BrokerActive;
use App\Services\OtpAuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class ModuleAvailabilityTest extends TestCase
{
    public function test_rent_route_is_unavailable_when_rent_is_disabled(): void
    {
        Cache::put(Setting::CACHE_KEY, ['module_rent_enabled' => '0']);

        $this->get('/rent')->assertStatus(503);
    }

    public function test_sell_route_is_unavailable_when_sell_is_disabled(): void
    {
        Cache::put(Setting::CACHE_KEY, ['module_sell_enabled' => '0']);

        $this->get('/buy')->assertStatus(503);
    }

    public function test_both_property_modules_off_block_property_browse_routes(): void
    {
        Cache::put(Setting::CACHE_KEY, [
            'module_rent_enabled' => '0',
            'module_sell_enabled' => '0',
        ]);

        $this->get('/rooms')->assertStatus(503);
        $this->get('/api/v1/rooms')->assertStatus(503);
    }

    public function test_owner_module_off_hides_and_blocks_owner_registration(): void
    {
        Cache::put(Setting::CACHE_KEY, [
            'owner_module_enabled' => '0',
            'owner_panel_enabled' => '1',
            'registration_enabled' => '1',
        ]);

        $this->get('/register?role=owner')->assertStatus(503);
        $this->post('/verify-registration-otp', ['role' => 'owner'])->assertStatus(503);
        $this->post('/api/v1/auth/register', ['role' => 'owner'])->assertStatus(503);
    }

    public function test_broker_module_off_blocks_broker_registration(): void
    {
        Cache::put(Setting::CACHE_KEY, [
            'broker_module_enabled' => '0',
            'registration_enabled' => '1',
        ]);

        $this->get('/register?role=broker')->assertStatus(503);
        $this->get('/register/broker')->assertStatus(503);
        $this->post('/verify-registration-otp', ['role' => 'broker'])->assertStatus(403);
        $this->postJson('/api/v1/auth/register', ['role' => 'broker'])->assertStatus(403);
    }

    public function test_broker_module_off_blocks_shared_broker_workspace_routes(): void
    {
        Cache::put(BrokerSetting::CACHE_KEY, ['broker_module_enabled' => '0']);
        Cache::put(Setting::CACHE_KEY, ['broker_module_enabled' => '0']);

        $broker = new User();
        $broker->id = 1;
        $broker->role = 'broker';
        $this->actingAs($broker);

        $this->get('/profile')->assertStatus(503);
        $this->get('/notifications')->assertStatus(503);
        $this->getJson('/api/v1/dashboard')->assertStatus(503);
        $this->getJson('/api/v1/profile')->assertStatus(503);
        $this->getJson('/api/v1/plans')->assertStatus(503);
        $this->postJson('/api/v1/payments/verify')->assertStatus(503);
    }

    public function test_web_registration_otp_is_not_sent_for_a_disabled_role(): void
    {
        Cache::put(BrokerSetting::CACHE_KEY, ['broker_module_enabled' => '0']);
        Cache::put(Setting::CACHE_KEY, ['broker_module_enabled' => '0']);

        $authService = \Mockery::mock(OtpAuthService::class);
        $authService->shouldReceive('parseIdentifier')->once()->andReturn([
            'email' => 'broker@example.test',
            'phone' => null,
            'is_valid' => true,
        ]);
        $authService->shouldNotReceive('findUser');
        $authService->shouldNotReceive('sendOtp');
        $this->app->instance(OtpAuthService::class, $authService);

        $this->postJson('/send-otp', [
            'email' => 'broker@example.test',
            'context' => 'register',
            'role' => 'broker',
        ])->assertStatus(503);
    }

    public function test_owner_cannot_submit_broker_listing_type_while_module_is_off(): void
    {
        Cache::put(BrokerSetting::CACHE_KEY, ['broker_module_enabled' => '0']);
        Cache::put(Setting::CACHE_KEY, ['broker_module_enabled' => '0']);

        $owner = new User();
        $owner->role = 'owner';
        $request = \Illuminate\Http\Request::create('/rooms', 'POST', ['listing_type' => 'broker']);
        $service = app(\App\Services\RoomManagementService::class);

        foreach (['createRoom', 'createRoomWithPayment'] as $method) {
            try {
                if ($method === 'createRoom') {
                    $service->createRoom($owner, [], $request);
                } else {
                    $service->createRoomWithPayment($owner, [], $request);
                }
                $this->fail('A broker listing was created while the broker module was disabled.');
            } catch (\Illuminate\Validation\ValidationException $exception) {
                $this->assertArrayHasKey('listing_type', $exception->errors());
            }
        }
    }

    public function test_legacy_owner_panel_setting_does_not_override_owner_module(): void
    {
        Cache::put(Setting::CACHE_KEY, [
            'owner_module_enabled' => '1',
            'owner_panel_enabled' => '0',
            'registration_enabled' => '1',
        ]);

        $this->postJson('/api/v1/auth/register', ['role' => 'owner'])->assertStatus(422);
    }

    public function test_owner_module_off_blocks_owner_workspace_and_private_room_view(): void
    {
        Cache::put(Setting::CACHE_KEY, ['owner_module_enabled' => '0']);

        $owner = new User();
        $owner->role = 'owner';
        $this->actingAs($owner);

        $this->get('/owner/dashboard')->assertStatus(503);
        $this->get('/owner/rooms')->assertStatus(503);
        $this->get('/owner/rooms/create')->assertStatus(503);
        $this->post('/owner/rooms')->assertStatus(503);
        $this->get('/rooms?view=mine')->assertStatus(503);
        $this->get('/notifications')->assertStatus(503);
        $this->get('/wishlist')->assertStatus(503);
        $this->getJson('/api/v1/owner/dashboard')->assertStatus(503);
        $this->postJson('/api/v1/owner/rooms')->assertStatus(503);
        $this->getJson('/api/v1/dashboard')->assertStatus(503);
        $this->getJson('/api/v1/auth/me')->assertStatus(503);
        $this->getJson('/api/v1/notifications')->assertStatus(503);
        $this->getJson('/api/v1/wishlist')->assertStatus(503);
    }

    public function test_owner_module_off_does_not_block_public_listing_browse_route(): void
    {
        Cache::put(Setting::CACHE_KEY, ['owner_module_enabled' => '0']);

        $owner = new User();
        $owner->role = 'owner';
        $request = \Illuminate\Http\Request::create('/rooms', 'GET');
        $request->setUserResolver(fn () => $owner);

        $response = app(\App\Http\Middleware\PlatformAvailability::class)->handle(
            $request,
            fn () => response('public browse route continued')
        );

        $this->assertSame('public browse route continued', $response->getContent());
    }

    public function test_owner_module_on_allows_owner_workspace_requests(): void
    {
        Cache::put(Setting::CACHE_KEY, ['owner_module_enabled' => '1']);

        $owner = new User();
        $owner->role = 'owner';
        $request = \Illuminate\Http\Request::create('/owner/dashboard', 'GET');
        $request->setUserResolver(fn () => $owner);

        $response = app(\App\Http\Middleware\PlatformAvailability::class)->handle(
            $request,
            fn () => response('owner workspace continued')
        );

        $this->assertSame('owner workspace continued', $response->getContent());
    }

    public function test_owner_module_toggle_does_not_change_public_listing_visibility_query(): void
    {
        Cache::put('active_property_type_ids', [1], 300);
        Cache::put('public_property_category_ids', [1], 300);
        Cache::put('active_room_type_option_ids', [1], 300);
        Cache::put('active_furnishing_option_ids', [1], 300);
        Cache::put('active_tenant_option_ids', [1], 300);

        Cache::put(Setting::CACHE_KEY, ['owner_module_enabled' => '0']);
        $queryWithOwnerModuleOff = \App\Models\Room::query()->publicVisible()->toSql();

        Cache::put(Setting::CACHE_KEY, ['owner_module_enabled' => '1']);
        $queryWithOwnerModuleOn = \App\Models\Room::query()->publicVisible()->toSql();

        $this->assertSame($queryWithOwnerModuleOn, $queryWithOwnerModuleOff);
    }

    public function test_owner_module_off_blocks_owner_otp_login_for_web_and_api(): void
    {
        Cache::put(Setting::CACHE_KEY, [
            'owner_module_enabled' => '0',
            'login_enabled' => '1',
        ]);

        $owner = new User();
        $owner->role = 'owner';

        $authService = \Mockery::mock(OtpAuthService::class);
        $authService->shouldReceive('parseIdentifier')->once()->andReturn([
            'email' => 'owner@example.test',
            'phone' => null,
        ]);
        $authService->shouldReceive('verifyOtp')->twice()->andReturn(true);
        $authService->shouldReceive('findUser')->twice()->andReturn($owner);
        $this->app->instance(OtpAuthService::class, $authService);

        $this->postJson('/verify-login-otp', [
            'email' => 'owner@example.test',
            'otp' => '123456',
        ])->assertStatus(503);

        $this->postJson('/api/v1/auth/login', [
            'email' => 'owner@example.test',
            'otp' => '123456',
        ])->assertStatus(503);
    }

    public function test_user_panel_off_blocks_user_workspace_and_apis(): void
    {
        Cache::put(Setting::CACHE_KEY, [
            'user_panel_enabled' => '0',
        ]);

        $user = new User();
        $user->id = 1;
        $user->role = 'user';
        $this->actingAs($user);

        $this->get('/profile')->assertStatus(503);
        $this->get('/wishlist')->assertStatus(503);
        $this->getJson('/api/v1/wishlist')->assertStatus(503);
        $this->getJson('/api/v1/dashboard')->assertStatus(503);
    }

    public function test_broker_module_off_blocks_broker_workspace_apis_and_directory(): void
    {
        Cache::put(BrokerSetting::CACHE_KEY, ['broker_module_enabled' => '0']);
        Cache::put(Setting::CACHE_KEY, [
            'broker_module_enabled' => '1',
        ]);

        $broker = new User();
        $broker->id = 1;
        $broker->role = 'broker';
        $this->actingAs($broker);

        $this->get('/agent/dashboard')->assertStatus(503);
        $this->getJson('/api/v1/broker/dashboard')->assertStatus(503);
        $this->get('/agencies')->assertStatus(503);
    }

    public function test_broker_approval_setting_is_non_applicable_when_module_is_off(): void
    {
        Cache::put(BrokerSetting::CACHE_KEY, [
            'broker_module_enabled' => '0',
            'broker_verification_enabled' => '1',
        ]);

        $this->assertFalse(Setting::isBrokerModuleEnabled());
        $this->assertFalse(Setting::isBrokerApprovalEnabled());
    }

    public function test_broker_approval_setting_is_enabled_when_both_switches_are_on(): void
    {
        Cache::put(Setting::CACHE_KEY, ['broker_module_enabled' => '1']);
        Cache::put(BrokerSetting::CACHE_KEY, [
            'broker_module_enabled' => '1',
            'broker_verification_enabled' => '1',
        ]);

        $this->assertTrue(Setting::isBrokerModuleEnabled());
        $this->assertTrue(Setting::isBrokerApprovalEnabled());
    }

    public function test_broker_approval_setting_is_disabled_when_its_switch_is_off(): void
    {
        Cache::put(Setting::CACHE_KEY, ['broker_module_enabled' => '1']);
        Cache::put(BrokerSetting::CACHE_KEY, [
            'broker_module_enabled' => '1',
            'broker_verification_enabled' => '0',
        ]);

        $this->assertTrue(Setting::isBrokerModuleEnabled());
        $this->assertFalse(Setting::isBrokerApprovalEnabled());
    }

    public function test_pending_broker_cannot_pass_active_middleware_even_if_active_flag_is_set(): void
    {
        $broker = new User();
        $broker->role = 'broker';
        $broker->broker_verification_status = 'pending';
        $broker->is_broker_active = true;
        $this->actingAs($broker);

        $response = app(BrokerActive::class)->handle(
            Request::create('/agent/rooms', 'POST'),
            fn () => response('continued')
        );

        $this->assertInstanceOf(\Illuminate\Http\RedirectResponse::class, $response);
        $this->assertSame(route('agent.dashboard'), $response->getTargetUrl());
    }

    public function test_only_approved_and_active_broker_passes_active_middleware(): void
    {
        $broker = new User();
        $broker->role = 'broker';
        $broker->broker_verification_status = 'approved';
        $broker->is_broker_active = true;
        $this->actingAs($broker);

        $response = app(BrokerActive::class)->handle(
            Request::create('/agent/rooms', 'POST'),
            fn () => response('continued')
        );

        $this->assertSame('continued', $response->getContent());
    }
}

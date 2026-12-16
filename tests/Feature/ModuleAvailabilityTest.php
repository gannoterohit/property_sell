<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\BrokerSetting;
use App\Models\User;
use App\Models\Room;
use App\Http\Middleware\BrokerActive;
use App\Http\Middleware\PlatformAvailability;
use App\Http\Resources\RoomResource;
use App\Services\OtpAuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class ModuleAvailabilityTest extends TestCase
{
    public function test_dual_approval_route_is_removed(): void
    {
        $this->assertFalse(\Illuminate\Support\Facades\Route::has('admin.rooms.verify'));
    }

    public function test_rent_module_off_blocks_rent_route_for_admin(): void
    {
        Cache::put(Setting::CACHE_KEY, [
            'module_rent_enabled' => '0',
            'module_sell_enabled' => '1',
        ]);

        $admin = new User();
        $admin->id = 1;
        $admin->role = 'admin';
        $request = Request::create('/rent', 'GET');
        $request->setUserResolver(fn () => $admin);

        $response = app(PlatformAvailability::class)->handle(
            $request,
            fn () => response('Rent route continued')
        );

        $this->assertSame(503, $response->getStatusCode());
    }

    public function test_rent_module_off_filters_member_rent_queries(): void
    {
        Cache::put('active_property_type_ids', [1], 300);
        Cache::put('public_property_category_ids', [1], 300);
        Cache::put('active_room_type_option_ids', [1], 300);
        Cache::put('active_furnishing_option_ids', [1], 300);
        Cache::put('active_tenant_option_ids', [1], 300);
        Cache::put(Setting::CACHE_KEY, [
            'module_rent_enabled' => '0',
            'module_sell_enabled' => '1',
        ]);

        $sql = \App\Models\Room::query()->publicVisible()->toSql();
        $this->assertStringContainsString('purpose', $sql);
    }

    public function test_rent_module_off_blocks_rent_listing_service_create(): void
    {
        Cache::put(Setting::CACHE_KEY, [
            'module_rent_enabled' => '0',
            'module_sell_enabled' => '1',
        ]);

        $owner = new User();
        $owner->role = 'owner';
        $request = \Illuminate\Http\Request::create('/rooms', 'POST', ['purpose' => 'rent']);

        try {
            app(\App\Services\RoomManagementService::class)->createRoom(
                $owner,
                ['purpose' => 'rent'],
                $request
            );
            $this->fail('A rental listing was created while Rent module was disabled.');
        } catch (\Illuminate\Validation\ValidationException $exception) {
            $this->assertArrayHasKey('purpose', $exception->errors());
        }
    }

    public function test_admin_create_room_is_blocked_when_both_property_modules_are_off(): void
    {
        Cache::put(Setting::CACHE_KEY, [
            'module_rent_enabled' => '0',
            'module_sell_enabled' => '0',
        ]);

        $this->expectException(\Symfony\Component\HttpKernel\Exception\HttpException::class);
        app(\App\Http\Controllers\AdminController::class)->createRoom();
    }

    public function test_admin_edit_is_blocked_for_disabled_property_purpose(): void
    {
        Cache::put(Setting::CACHE_KEY, [
            'module_rent_enabled' => '1',
            'module_sell_enabled' => '0',
        ]);

        $sale = new Room();
        $sale->purpose = 'sell';

        $this->expectException(\Symfony\Component\HttpKernel\Exception\HttpException::class);
        app(\App\Http\Controllers\AdminController::class)->editRoom($sale);
    }

    public function test_sell_module_off_blocks_sell_listing_creation_in_service(): void
    {
        Cache::put(Setting::CACHE_KEY, ['module_sell_enabled' => '0']);

        $owner = new User();
        $owner->role = 'owner';
        $request = \Illuminate\Http\Request::create('/rooms', 'POST', ['purpose' => 'sell']);
        $service = app(\App\Services\RoomManagementService::class);

        try {
            $service->createRoom($owner, ['purpose' => 'sell'], $request);
            $this->fail('A sale listing was created while the Sell module was disabled.');
        } catch (\Illuminate\Validation\ValidationException $exception) {
            $this->assertArrayHasKey('purpose', $exception->errors());
        }
    }

    public function test_sell_module_off_blocks_admin_buy_route(): void
    {
        Cache::put(Setting::CACHE_KEY, ['module_sell_enabled' => '0']);

        $admin = new User();
        $admin->id = 1;
        $admin->role = 'admin';
        $request = Request::create('/buy', 'GET');
        $request->setUserResolver(fn () => $admin);

        $response = app(PlatformAvailability::class)->handle(
            $request,
            fn () => response('Sell route continued')
        );

        $this->assertSame(503, $response->getStatusCode());
    }

    public function test_sell_public_visibility_is_independent_of_rent_setting(): void
    {
        Cache::put('active_property_type_ids', [1], 300);
        Cache::put('public_property_category_ids', [1], 300);
        Cache::put('active_room_type_option_ids', [1], 300);
        Cache::put('active_furnishing_option_ids', [1], 300);
        Cache::put('active_tenant_option_ids', [1], 300);

        Cache::put(Setting::CACHE_KEY, [
            'module_rent_enabled' => '1',
            'module_sell_enabled' => '0',
        ]);
        $rentOnlySql = \App\Models\Room::query()->publicVisible()->toSql();
        $this->assertStringContainsString('purpose', $rentOnlySql);

        Cache::put(Setting::CACHE_KEY, [
            'module_rent_enabled' => '0',
            'module_sell_enabled' => '1',
        ]);
        $sellOnlySql = \App\Models\Room::query()->publicVisible()->toSql();
        $this->assertStringContainsString('purpose', $sellOnlySql);
    }

    public function test_colonies_module_off_blocks_admin_and_colony_api_routes(): void
    {
        Cache::put(Setting::CACHE_KEY, ['module_colonies_enabled' => '0']);

        $admin = new User();
        $admin->id = 1;
        $admin->role = 'admin';

        foreach (['/admin/colonies', '/api/v1/colonies/1/brochure'] as $path) {
            $request = Request::create($path, 'GET');
            $request->setUserResolver(fn () => $admin);

            $response = app(PlatformAvailability::class)->handle(
                $request,
                fn () => response('Colony route continued')
            );

            $this->assertSame(503, $response->getStatusCode(), $path);
        }
    }

    public function test_colonies_module_on_keeps_admin_colony_routes_available(): void
    {
        Cache::put(Setting::CACHE_KEY, ['module_colonies_enabled' => '1']);

        $admin = new User();
        $admin->id = 1;
        $admin->role = 'admin';
        $request = Request::create('/admin/colonies', 'GET');
        $request->setUserResolver(fn () => $admin);

        $response = app(PlatformAvailability::class)->handle(
            $request,
            fn () => response('Admin Colony route continued')
        );

        $this->assertSame('Admin Colony route continued', $response->getContent());
    }

    public function test_public_room_resource_hides_colony_fields_when_module_is_off(): void
    {
        Cache::put(Setting::CACHE_KEY, [
            'module_colonies_enabled' => '0',
            'broker_module_enabled' => '0',
        ]);

        $room = new class extends Room {
            public function roomTypeLabel(): string
            {
                return 'Property';
            }

            public function furnishingTypeLabel(): string
            {
                return 'Unfurnished';
            }

            public function tenantTypeLabel(): string
            {
                return 'All';
            }

            public function publicAmenities(): array
            {
                return [];
            }

            public function isForSell(): bool
            {
                return false;
            }

            public function displayPrice(): string
            {
                return '₹0/mo';
            }

            public function possessionLabel(): string
            {
                return 'N/A';
            }
        };

        $data = (new RoomResource($room))->toArray(Request::create('/api/v1/rooms/1', 'GET'));

        $this->assertArrayNotHasKey('colony_id', $data);
        $this->assertArrayNotHasKey('colony', $data);
    }

    public function test_colony_city_routes_redirect_home_when_module_is_off(): void
    {
        Cache::put(Setting::CACHE_KEY, ['module_colonies_enabled' => '0']);

        $this->get('/bhopal/colonies')->assertRedirect(route('home'));
        $this->get('/bhopal/townships-and-plots')->assertRedirect(route('home'));
    }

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

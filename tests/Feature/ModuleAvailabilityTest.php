<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use App\Services\OtpAuthService;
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

        $this->post('/verify-registration-otp', ['role' => 'broker'])->assertStatus(403);
        $this->postJson('/api/v1/auth/register', ['role' => 'broker'])->assertStatus(403);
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
        $this->get('/rooms?view=mine')->assertStatus(503);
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
}

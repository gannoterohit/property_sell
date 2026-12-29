<?php

namespace Tests\Feature;

use App\Models\AdminRole;
use App\Models\TwoFactorAuth;
use App\Models\User;
use App\Support\Totp;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class TwoFactorSecurityTest extends TestCase
{
    private string $previousConnection;

    protected function setUp(): void
    {
        parent::setUp();

        $this->previousConnection = DB::getDefaultConnection();
        config(['database.connections.two_factor_test' => [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
            'foreign_key_constraints' => false,
        ]]);
        DB::purge('two_factor_test');
        DB::setDefaultConnection('two_factor_test');

        Schema::create('settings', function (Blueprint $table): void {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });
        Schema::create('admin_roles', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('description')->nullable();
            $table->json('permissions')->nullable();
            $table->boolean('is_system')->default(false);
            $table->timestamps();
        });
        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('role')->default('admin');
            $table->boolean('is_blocked')->default(false);
            $table->boolean('is_staff_active')->default(true);
            $table->unsignedBigInteger('admin_role_id')->nullable();
            $table->timestamp('force_logout_at')->nullable();
            $table->timestamp('last_admin_login_at')->nullable();
            $table->string('referral_code')->nullable();
            $table->string('avatar')->nullable();
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('admin_login_histories', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('email')->nullable();
            $table->string('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            $table->string('status')->nullable();
            $table->string('failure_reason')->nullable();
            $table->timestamps();
        });
        Schema::create('admin_activity_logs', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('actor_id')->nullable();
            $table->string('action')->nullable();
            $table->text('description')->nullable();
            $table->string('route_name')->nullable();
            $table->string('method')->nullable();
            $table->string('subject_type')->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->string('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
        });
        Schema::create('two_factor_auth', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('user_id')->unique();
            $table->text('secret')->nullable();
            $table->boolean('is_enabled')->default(false);
            $table->json('recovery_codes')->nullable();
            $table->timestamp('enabled_at')->nullable();
            $table->timestamps();
        });
        Schema::create('admin_notifications', function (Blueprint $table): void {
            $table->id();
            $table->string('type')->nullable();
            $table->string('title')->nullable();
            $table->text('message')->nullable();
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });
        Schema::create('rooms', function (Blueprint $table): void {
            $table->id();
            $table->string('moderation_status')->default('normal');
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('colonies', function (Blueprint $table): void {
            $table->id();
            $table->string('status')->default('approved');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    protected function tearDown(): void
    {
        DB::setDefaultConnection($this->previousConnection);
        DB::purge('two_factor_test');
        parent::tearDown();
    }

    private function makeAdmin(): User
    {
        $role = AdminRole::create([
            'name' => 'Super Admin',
            'slug' => 'super-admin-2fa',
            'permissions' => ['*'],
            'is_system' => true,
        ]);

        return User::create([
            'name' => 'Test Admin',
            'email' => 'admin2fa@example.com',
            'password' => Hash::make('Secret@123'),
            'role' => 'admin',
            'is_staff_active' => true,
            'is_blocked' => false,
            'admin_role_id' => $role->id,
        ]);
    }

    public function test_portal_login_replaces_old_passkey_url(): void
    {
        $this->assertStringEndsWith('/portal/login', route('admin.login-access'));

        $this->get('/portal/login')
            ->assertStatus(200)
            ->assertSee('Admin Login')
            ->assertDontSee('access_passkey');
    }

    public function test_2fa_bypass_is_blocked_and_valid_totp_unlocks_admin(): void
    {
        $admin = $this->makeAdmin();
        $secret = Totp::generateSecret();
        TwoFactorAuth::create([
            'user_id' => $admin->id,
            'secret' => $secret,
            'is_enabled' => true,
            'recovery_codes' => ['ALPHA-11111', 'BRAVO-22222'],
        ]);

        // 1. Login redirects to 2FA verify screen
        $this->post('/portal/login', [
            'email' => 'admin2fa@example.com',
            'password' => 'Secret@123',
        ])->assertRedirect(route('admin.2fa.verify'));

        // 2. Trying to bypass middleware directly to /admin/2fa/setup is blocked
        $this->get(route('admin.2fa.setup'))
            ->assertRedirect(route('admin.2fa.verify'));

        // 3. Invalid code stays blocked
        $this->post(route('admin.2fa.verify.submit'), ['code' => '000000'])
            ->assertSessionHasErrors('code');

        // 4. Valid TOTP unlocks admin
        $validCode = Totp::getCode($secret);
        $this->post(route('admin.2fa.verify.submit'), ['code' => $validCode])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertTrue((bool) session('2fa_verified.' . $admin->id));
    }

    public function test_recovery_code_works_once_and_is_consumed(): void
    {
        $admin = $this->makeAdmin();
        TwoFactorAuth::create([
            'user_id' => $admin->id,
            'secret' => Totp::generateSecret(),
            'is_enabled' => true,
            'recovery_codes' => ['ONCE1-ABCDE', 'ONCE2-FGHIJ'],
        ]);

        $this->actingAs($admin)
            ->post(route('admin.2fa.verify.submit'), ['recovery_code' => 'ONCE1-ABCDE'])
            ->assertRedirect(route('admin.dashboard'));

        $remaining = TwoFactorAuth::where('user_id', $admin->id)->first()->recovery_codes;
        $this->assertSame(['ONCE2-FGHIJ'], $remaining);
    }

    public function test_disable_and_re_enable_persists_new_secret(): void
    {
        $admin = $this->makeAdmin();
        $oldSecret = Totp::generateSecret();
        TwoFactorAuth::create([
            'user_id' => $admin->id,
            'secret' => $oldSecret,
            'is_enabled' => true,
            'recovery_codes' => ['CODE1-11111'],
        ]);

        // Verified session
        $this->actingAs($admin)
            ->withSession(['2fa_verified.' . $admin->id => true]);

        // Disable requires correct password
        $this->post(route('admin.2fa.disable'), ['current_password' => 'wrong'])
            ->assertSessionHasErrors('current_password');

        $this->post(route('admin.2fa.disable'), ['current_password' => 'Secret@123'])
            ->assertRedirect(route('admin.2fa.setup'));

        $tf = TwoFactorAuth::where('user_id', $admin->id)->first();
        $this->assertFalse($tf->is_enabled);
        $this->assertNull($tf->secret);

        // Visiting setup generates & persists a new secret (null secret edge case)
        $this->get(route('admin.2fa.setup'))->assertStatus(200);
        $tf->refresh();
        $this->assertNotNull($tf->secret);
        $this->assertNotSame($oldSecret, $tf->secret);

        // Enabling with valid code sets is_enabled=true and keeps session verified
        $this->post(route('admin.2fa.enable'), [
            'code' => Totp::getCode($tf->secret),
            'generate_recovery_codes' => 1,
        ])->assertRedirect(route('admin.2fa.setup'));

        $tf->refresh();
        $this->assertTrue($tf->is_enabled);
        $this->assertCount(8, $tf->recovery_codes);
        $this->assertTrue((bool) session('2fa_verified.' . $admin->id));
    }
}

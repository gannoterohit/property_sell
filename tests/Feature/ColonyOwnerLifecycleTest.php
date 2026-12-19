<?php

namespace Tests\Feature;

use App\Models\Colony;
use App\Models\ColonyEnquiry;
use App\Models\Otp;
use App\Models\Setting;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ColonyOwnerLifecycleTest extends TestCase
{
    private string $previousConnection;

    protected function setUp(): void
    {
        parent::setUp();

        $this->previousConnection = DB::getDefaultConnection();
        config(['database.connections.colony_lifecycle_test' => [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
            'foreign_key_constraints' => false,
        ]]);
        DB::purge('colony_lifecycle_test');
        DB::setDefaultConnection('colony_lifecycle_test');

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
            $table->json('permissions');
            $table->boolean('is_system')->default(false);
            $table->timestamps();
        });
        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('email')->nullable()->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('phone')->nullable()->unique();
            $table->string('password')->nullable();
            $table->string('role')->default('user');
            $table->unsignedBigInteger('admin_role_id')->nullable();
            $table->boolean('is_staff_active')->default(true);
            $table->boolean('is_verified')->default(false);
            $table->string('verification_status')->default('pending');
            $table->boolean('is_blocked')->default(false);
            $table->string('block_reason')->nullable();
            $table->string('referral_code')->nullable();
            $table->unsignedBigInteger('referred_by_id')->nullable();
            $table->integer('free_unlocks')->default(0);
            $table->timestamp('force_logout_at')->nullable();
            $table->rememberToken();
            $table->softDeletes();
            $table->timestamps();
        });
        Schema::create('otps', function (Blueprint $table): void {
            $table->id();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('identifier')->nullable();
            $table->string('code');
            $table->timestamp('expires_at');
            $table->boolean('used')->default(false);
            $table->timestamps();
        });
        Schema::create('personal_access_tokens', function (Blueprint $table): void {
            $table->id();
            $table->morphs('tokenable');
            $table->string('name');
            $table->string('token', 64)->unique();
            $table->text('abilities')->nullable();
            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });
        Schema::create('property_types', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('slug')->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
        Schema::create('property_categories', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('property_type_id')->nullable();
            $table->string('name');
            $table->string('slug')->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
        Schema::create('room_options', function (Blueprint $table): void {
            $table->id();
            $table->string('group')->nullable();
            $table->string('key')->nullable();
            $table->string('label')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
        Schema::create('cms_pages', function (Blueprint $table): void {
            $table->id();
            $table->string('slug')->nullable();
            $table->string('title')->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
        Schema::create('staff_assignments', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('scope_type');
            $table->string('scope_value');
            $table->string('scope_label')->nullable();
            $table->unsignedBigInteger('assigned_by')->nullable();
            $table->timestamps();
        });
        Schema::create('cities', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('state')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
        Schema::create('colonies', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('city_id')->nullable();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('project_type')->default('plotted_development');
            $table->string('city');
            $table->string('state')->nullable();
            $table->string('locality')->nullable();
            $table->text('address')->nullable();
            $table->string('rera_number')->nullable();
            $table->boolean('rera_approved')->default(false);
            $table->boolean('tncp_approved')->default(false);
            $table->boolean('bank_approved')->default(false);
            $table->text('approved_banks')->nullable();
            $table->string('brochure_file')->nullable();
            $table->json('unit_configurations')->nullable();
            $table->json('highlights')->nullable();
            $table->json('amenities')->nullable();
            $table->json('gallery_images')->nullable();
            $table->json('floor_plan_images')->nullable();
            $table->string('status')->default('pending_verification');
            $table->boolean('is_verified')->default(false);
            $table->string('verification_status')->default('pending');
            $table->unsignedBigInteger('verified_by')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->integer('views_count')->default(0);
            $table->integer('leads_count')->default(0);
            $table->softDeletes();
            $table->timestamps();
        });
        Schema::create('colony_enquiries', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('colony_id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('name');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->string('status')->default('new');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
        Schema::create('rooms', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('broker_id')->nullable();
            $table->unsignedBigInteger('colony_id')->nullable();
            $table->unsignedBigInteger('property_type_id')->nullable();
            $table->unsignedBigInteger('property_category_id')->nullable();
            $table->unsignedBigInteger('room_type_option_id')->nullable();
            $table->unsignedBigInteger('furnishing_option_id')->nullable();
            $table->unsignedBigInteger('tenant_option_id')->nullable();
            $table->string('status')->default('pending');
            $table->string('listing_status')->default('pending');
            $table->boolean('listing_fee_paid')->default(false);
            $table->string('landmarks')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
        Schema::create('user_notifications', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('type');
            $table->string('title');
            $table->text('message')->nullable();
            $table->string('link')->nullable();
            $table->string('icon')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
        Schema::create('admin_notifications', function (Blueprint $table): void {
            $table->id();
            $table->string('type');
            $table->string('title');
            $table->text('message');
            $table->string('action_url')->nullable();
            $table->string('icon')->nullable();
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });
        Schema::create('admin_activity_logs', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('actor_id')->nullable();
            $table->string('action');
            $table->string('description');
            $table->string('route_name')->nullable();
            $table->string('method')->nullable();
            $table->string('subject_type')->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
        });

        Setting::updateOrCreate(['key' => 'module_colonies_enabled'], ['value' => '1']);
        Setting::updateOrCreate(['key' => 'module_owner_enabled'], ['value' => '1']);
        Setting::updateOrCreate(['key' => 'module_broker_enabled'], ['value' => '1']);
        Setting::updateOrCreate(['key' => 'property_enquiry_enabled'], ['value' => '1']);
        if (method_exists(Setting::class, 'clearCache')) {
            Setting::clearCache();
        }
    }

    protected function tearDown(): void
    {
        DB::setDefaultConnection($this->previousConnection);
        DB::purge('colony_lifecycle_test');
        parent::tearDown();
    }

    public function test_grants_direct_dashboard_access_after_colony_owner_otp_registration(): void
    {
        $email = 'new.colony.owner@example.test';
        Otp::saveForIdentifier($email, '123456');

        $response = $this->postJson('/verify-registration-otp', [
            'name' => 'Test Colony Owner',
            'email' => $email,
            'role' => 'colony_owner',
            'otp' => '123456',
        ]);

        $response->assertOk()->assertJsonPath('success', true);
        $user = User::where('email', $email)->firstOrFail();
        $this->assertSame('colony_owner', $user->role);
        $this->assertFalse((bool) $user->is_blocked);

        $this->actingAs($user)
            ->get(route('colony-owner.dashboard'))
            ->assertOk();
    }

    public function test_blocks_colony_owner_from_owner_broker_and_room_routes(): void
    {
        $colonyOwner = User::create([
            'name' => 'Colony Owner',
            'email' => 'co@example.test',
            'role' => 'colony_owner',
        ]);

        $this->actingAs($colonyOwner)->getJson(route('owner.dashboard'))->assertForbidden();
        $this->actingAs($colonyOwner)->getJson(route('owner.rooms.create'))->assertForbidden();
        $this->actingAs($colonyOwner)->getJson(route('agent.dashboard'))->assertForbidden();
        $this->actingAs($colonyOwner)->getJson(route('agent.rooms.create'))->assertForbidden();

        $this->actingAs($colonyOwner, 'sanctum')->getJson('/api/v1/owner/dashboard')->assertForbidden();
        $this->actingAs($colonyOwner, 'sanctum')->getJson('/api/v1/broker/dashboard')->assertForbidden();
    }

    public function test_returns_approved_live_colony_to_pending_verification_on_critical_change(): void
    {
        $owner = User::create([
            'name' => 'Colony Owner',
            'email' => 'reverify@example.test',
            'role' => 'colony_owner',
        ]);
        $colony = Colony::create([
            'user_id' => $owner->id,
            'name' => 'Green Valley Township',
            'slug' => 'green-valley-township',
            'project_type' => 'plotted_development',
            'city' => 'Indore',
            'address' => 'AB Bypass Road',
            'status' => 'active',
            'is_verified' => true,
            'verification_status' => 'verified',
            'rera_number' => 'P-IND-001',
        ]);

        $enquiry = ColonyEnquiry::create([
            'colony_id' => $colony->id,
            'name' => 'Buyer One',
            'phone' => '9876543210',
            'status' => 'new',
        ]);

        $this->actingAs($owner)
            ->put(route('colony-owner.colonies.update', $colony), [
                'name' => 'Green Valley Township Updated',
                'project_type' => 'plotted_development',
                'city' => 'Indore',
                'address' => 'AB Bypass Road',
                'status' => 'active',
                'rera_number' => 'P-IND-999',
            ])
            ->assertRedirect(route('colony-owner.colonies.edit', $colony));

        $colony->refresh();
        $this->assertSame('pending_verification', $colony->status);
        $this->assertFalse((bool) $colony->is_verified);
        $this->assertSame('pending', $colony->verification_status);
        $this->assertFalse($colony->isPubliclyVisible());
        $this->assertTrue(ColonyEnquiry::whereKey($enquiry->id)->exists());
    }

    public function test_enforces_cross_owner_isolation_on_web_and_api(): void
    {
        $ownerA = User::create(['name' => 'Owner A', 'email' => 'a@example.test', 'role' => 'colony_owner']);
        $ownerB = User::create(['name' => 'Owner B', 'email' => 'b@example.test', 'role' => 'colony_owner']);
        $colonyA = Colony::create([
            'user_id' => $ownerA->id,
            'name' => 'Owner A Colony',
            'slug' => 'owner-a-colony',
            'project_type' => 'plotted_development',
            'city' => 'Indore',
            'address' => 'Road A',
            'status' => 'pending_verification',
            'is_verified' => false,
            'verification_status' => 'pending',
        ]);
        $leadA = ColonyEnquiry::create([
            'colony_id' => $colonyA->id,
            'name' => 'Secret Buyer',
            'phone' => '9123456789',
            'status' => 'new',
        ]);

        $this->actingAs($ownerB)->getJson(route('colony-owner.colonies.show', $colonyA))->assertForbidden();
        $this->actingAs($ownerB)->getJson(route('colony-owner.colonies.edit', $colonyA))->assertForbidden();
        $this->actingAs($ownerB)->deleteJson(route('colony-owner.colonies.destroy', $colonyA))->assertForbidden();
        $this->actingAs($ownerB)->postJson(route('colony-owner.colonies.leads.status', $leadA), ['status' => 'contacted'])->assertForbidden();

        $this->actingAs($ownerB, 'sanctum')->getJson("/api/v1/colony-owner/colonies/{$colonyA->id}")->assertNotFound();
        $this->actingAs($ownerB, 'sanctum')->patchJson("/api/v1/colony-owner/colonies/leads/{$leadA->id}/status", ['status' => 'contacted'])->assertForbidden();
    }

    public function test_enforces_module_off_on_colony_owner_web_and_api(): void
    {
        $owner = User::create(['name' => 'Owner Off', 'email' => 'off@example.test', 'role' => 'colony_owner']);
        $colony = Colony::create([
            'user_id' => $owner->id,
            'name' => 'Test Colony',
            'slug' => 'test-colony-off',
            'project_type' => 'plotted_development',
            'city' => 'Indore',
            'address' => 'Road',
            'status' => 'active',
            'is_verified' => true,
            'verification_status' => 'verified',
        ]);

        Setting::updateOrCreate(['key' => 'module_colonies_enabled'], ['value' => '0']);
        if (method_exists(Setting::class, 'clearCache')) {
            Setting::clearCache();
        }

        $this->assertContains($this->actingAs($owner)->get(route('colony-owner.dashboard'))->getStatusCode(), [404, 503]);
        $this->assertContains($this->actingAs($owner)->get(route('colony-owner.profile'))->getStatusCode(), [404, 503]);
        $this->assertContains($this->actingAs($owner, 'sanctum')->getJson('/api/v1/colony-owner/colonies/options')->getStatusCode(), [404, 503]);
        $this->assertContains($this->actingAs($owner, 'sanctum')->getJson("/api/v1/colony-owner/colonies/{$colony->id}")->getStatusCode(), [404, 503]);
        $this->assertContains($this->actingAs($owner, 'sanctum')->deleteJson("/api/v1/colony-owner/colonies/{$colony->id}")->getStatusCode(), [404, 503]);
    }

    public function test_does_not_infinite_redirect_when_brochure_file_is_missing(): void
    {
        $owner = User::create(['name' => 'Owner B', 'email' => 'brochure@example.test', 'role' => 'colony_owner']);
        $colony = Colony::create([
            'user_id' => $owner->id,
            'name' => 'Missing Brochure Colony',
            'slug' => 'missing-brochure-colony',
            'project_type' => 'plotted_development',
            'city' => 'Indore',
            'address' => 'Bypass Road',
            'status' => 'active',
            'is_verified' => true,
            'verification_status' => 'verified',
            'brochure_file' => 'missing/nonexistent-brochure.pdf',
        ]);

        $this->get(route('colonies.brochure', $colony))
            ->assertRedirect(route('colonies.show', $colony->slug));
    }

    public function test_logs_out_blocked_colony_owner_accounts_globally(): void
    {
        $owner = User::create([
            'name' => 'Blocked Owner',
            'email' => 'blocked@example.test',
            'role' => 'colony_owner',
            'is_blocked' => true,
            'block_reason' => 'Policy violation',
        ]);

        $this->actingAs($owner)
            ->get(route('colony-owner.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_creates_notifications_for_colony_owner_on_approval_and_rejection(): void
    {
        $owner = User::create(['name' => 'Mod Owner', 'email' => 'mod@example.test', 'role' => 'colony_owner']);
        $admin = User::create(['name' => 'Super Admin', 'email' => 'sa@example.test', 'role' => 'admin', 'is_staff_active' => true]);
        $colony = Colony::create([
            'user_id' => $owner->id,
            'name' => 'Moderation Colony',
            'slug' => 'moderation-colony',
            'project_type' => 'plotted_development',
            'city' => 'Indore',
            'address' => 'Road',
            'status' => 'pending_verification',
            'is_verified' => false,
            'verification_status' => 'pending',
        ]);

        $this->actingAs($admin)->post(route('admin.colonies.approve', $colony))->assertRedirect();
        $this->assertTrue(UserNotification::where('user_id', $owner->id)->where('type', 'colony_approved')->exists());

        $colony->update(['status' => 'pending_verification', 'is_verified' => false, 'verification_status' => 'pending']);
        $this->actingAs($admin)->post(route('admin.colonies.reject', $colony), ['rejection_reason' => 'Upload clear RERA document'])->assertRedirect();
        $this->assertTrue(UserNotification::where('user_id', $owner->id)->where('type', 'colony_rejected')->exists());
    }
}

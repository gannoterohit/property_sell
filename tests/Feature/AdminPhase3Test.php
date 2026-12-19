<?php

namespace Tests\Feature;

use App\Models\AdminActivityLog;
use App\Models\AdminRole;
use App\Models\Colony;
use App\Models\Room;
use App\Models\Setting;
use App\Models\StaffAssignment;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminPhase3Test extends TestCase
{
    private string $previousConnection;

    protected function setUp(): void
    {
        parent::setUp();

        $this->previousConnection = DB::getDefaultConnection();
        config(['database.connections.admin_phase3_test' => [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
            'foreign_key_constraints' => false,
        ]]);
        DB::purge('admin_phase3_test');
        DB::setDefaultConnection('admin_phase3_test');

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
            $table->string('password')->nullable();
            $table->string('role')->default('user');
            $table->unsignedBigInteger('admin_role_id')->nullable();
            $table->boolean('is_staff_active')->default(true);
            $table->boolean('is_blocked')->default(false);
            $table->string('referral_code')->nullable();
            $table->timestamp('force_logout_at')->nullable();
            $table->softDeletes();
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
        Schema::create('colonies', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('city')->default('Indore');
            $table->string('locality')->nullable();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('status')->default('pending_verification');
            $table->boolean('is_verified')->default(false);
            $table->string('verification_status')->default('pending');
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->unsignedBigInteger('verified_by')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
        Schema::create('rooms', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('colony_id')->nullable();
            $table->string('slug')->nullable();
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
        if (method_exists(Setting::class, 'clearCache')) {
            Setting::clearCache();
        }
    }

    protected function tearDown(): void
    {
        DB::setDefaultConnection($this->previousConnection);
        DB::purge('admin_phase3_test');
        parent::tearDown();
    }

    public function test_restores_soft_deleted_member_and_handles_duplicate_restore_safely(): void
    {
        $admin = User::create(['name' => 'Super', 'email' => 's@example.test', 'role' => 'admin', 'is_staff_active' => true]);
        $member = User::create(['name' => 'Del Owner', 'email' => 'do@example.test', 'role' => 'colony_owner']);
        $member->delete();

        $this->actingAs($admin)->post(route('admin.members.restore', $member->id))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertNull($member->fresh()->deleted_at);

        // Duplicate restore returns safe warning
        $this->actingAs($admin)->post(route('admin.members.restore', $member->id))
            ->assertRedirect()
            ->assertSessionHas('warning');
    }

    public function test_bulk_approve_reject_and_archive_respect_status_transitions_and_logs(): void
    {
        $admin = User::create(['name' => 'Super', 'email' => 's2@example.test', 'role' => 'admin', 'is_staff_active' => true]);
        $owner = User::create(['name' => 'CO', 'email' => 'co2@example.test', 'role' => 'colony_owner']);

        $pending = Colony::create(['user_id' => $owner->id, 'name' => 'Pending C', 'slug' => 'pending-c', 'status' => 'pending_verification', 'is_verified' => false, 'verification_status' => 'pending']);
        $alreadyActive = Colony::create(['user_id' => $owner->id, 'name' => 'Active C', 'slug' => 'active-c', 'status' => 'active', 'is_verified' => true, 'verification_status' => 'verified']);
        $withRoom = Colony::create(['user_id' => $owner->id, 'name' => 'Linked C', 'slug' => 'linked-c', 'status' => 'active', 'is_verified' => true, 'verification_status' => 'verified']);
        Room::create(['colony_id' => $withRoom->id]);

        // Bulk Approve: approves pending, skips already active
        $this->actingAs($admin)->post(route('admin.colonies.bulk'), [
            'bulk_action' => 'approve',
            'colony_ids' => [$pending->id, $alreadyActive->id],
        ])->assertRedirect(route('admin.colonies.index'));

        $this->assertSame('active', $pending->fresh()->status);
        $this->assertTrue((bool) $pending->fresh()->is_verified);
        $this->assertTrue(AdminActivityLog::where('action', 'colony.bulk_approved')->where('subject_id', $pending->id)->exists());

        // Bulk Reject: rejects pending-now-active with reason
        $this->actingAs($admin)->post(route('admin.colonies.bulk'), [
            'bulk_action' => 'reject',
            'colony_ids' => [$pending->id],
            'rejection_reason' => 'Documents expired',
        ])->assertRedirect(route('admin.colonies.index'));
        $this->assertSame('rejected', $pending->fresh()->status);
        $this->assertSame('Documents expired', $pending->fresh()->rejection_reason);

        // Bulk Archive: soft-deletes colony without room, marks inactive if room attached
        $this->actingAs($admin)->post(route('admin.colonies.bulk'), [
            'bulk_action' => 'archive',
            'colony_ids' => [$alreadyActive->id, $withRoom->id],
        ])->assertRedirect(route('admin.colonies.index'));

        $this->assertTrue($alreadyActive->fresh()->trashed());
        $this->assertFalse($withRoom->fresh()->trashed());
        $this->assertSame('inactive', $withRoom->fresh()->status);
    }

    public function test_bulk_action_enforces_staff_scope_and_permissions(): void
    {
        $role = AdminRole::create([
            'name' => 'Colony Approver',
            'slug' => 'colony_approver',
            'permissions' => ['dashboard.view', 'colonies.view', 'colonies.approve'],
        ]);
        $staff = User::create(['name' => 'Staff', 'email' => 'st@example.test', 'role' => 'admin', 'admin_role_id' => $role->id, 'is_staff_active' => true]);
        $owner = User::create(['name' => 'CO', 'email' => 'co3@example.test', 'role' => 'colony_owner']);

        $inScope = Colony::create(['user_id' => $owner->id, 'name' => 'In Scope', 'slug' => 'in-scope', 'status' => 'pending_verification', 'is_verified' => false, 'verification_status' => 'pending']);
        $outScope = Colony::create(['user_id' => $owner->id, 'name' => 'Out Scope', 'slug' => 'out-scope', 'status' => 'pending_verification', 'is_verified' => false, 'verification_status' => 'pending']);

        StaffAssignment::create(['user_id' => $staff->id, 'scope_type' => 'colony', 'scope_value' => (string) $inScope->id]);

        // Bulk archive forbidden (no colonies.delete permission)
        $this->actingAs($staff)->postJson(route('admin.colonies.bulk'), [
            'bulk_action' => 'archive',
            'colony_ids' => [$inScope->id],
        ])->assertForbidden();

        // Bulk approve only affects inScope colony
        $this->actingAs($staff)->post(route('admin.colonies.bulk'), [
            'bulk_action' => 'approve',
            'colony_ids' => [$inScope->id, $outScope->id],
        ])->assertRedirect(route('admin.colonies.index'));

        $this->assertSame('active', $inScope->fresh()->status);
        $this->assertSame('pending_verification', $outScope->fresh()->status);
    }
}

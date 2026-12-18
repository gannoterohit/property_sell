<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\ColonyController as AdminColonyController;
use App\Models\Colony;
use App\Models\ColonyEnquiry;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ColonyStaffScopeSecurityTest extends TestCase
{
    private string $previousConnection;

    protected function setUp(): void
    {
        parent::setUp();

        $this->previousConnection = DB::getDefaultConnection();
        config(['database.connections.colony_scope_test' => [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
            'foreign_key_constraints' => true,
        ]]);
        DB::purge('colony_scope_test');
        DB::setDefaultConnection('colony_scope_test');

        Schema::create('admin_roles', function ($table): void {
            $table->id();
            $table->string('name');
            $table->string('slug');
            $table->text('description')->nullable();
            $table->json('permissions');
            $table->boolean('is_system')->default(false);
            $table->timestamps();
        });
        Schema::create('users', function ($table): void {
            $table->id();
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('password')->nullable();
            $table->string('role')->nullable();
            $table->unsignedBigInteger('admin_role_id')->nullable();
            $table->boolean('is_staff_active')->default(true);
            $table->boolean('is_blocked')->default(false);
            $table->string('referral_code')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
        Schema::create('staff_assignments', function ($table): void {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('scope_type');
            $table->string('scope_value');
            $table->string('scope_label')->nullable();
            $table->unsignedBigInteger('assigned_by')->nullable();
            $table->timestamps();
        });
        Schema::create('colonies', function ($table): void {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('city')->nullable();
            $table->string('name');
            $table->string('slug');
            $table->string('status')->default('pending_verification');
            $table->boolean('is_verified')->default(false);
            $table->string('verification_status')->default('pending');
            $table->softDeletes();
            $table->timestamps();
        });
        Schema::create('rooms', function ($table): void {
            $table->id();
            $table->unsignedBigInteger('colony_id')->nullable();
            $table->softDeletes();
        });
        Schema::create('colony_enquiries', function ($table): void {
            $table->id();
            $table->unsignedBigInteger('colony_id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('name');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->string('intent')->nullable();
            $table->string('preferred_unit')->nullable();
            $table->text('message')->nullable();
            $table->string('status')->default('new');
            $table->string('source')->nullable();
            $table->text('notes')->nullable();
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
        });

        DB::table('admin_roles')->insert([
            'id' => 1,
            'name' => 'Restricted staff',
            'slug' => 'restricted-staff',
            'permissions' => json_encode(['colonies.view', 'leads.export']),
            'is_system' => false,
        ]);
    }

    protected function tearDown(): void
    {
        Auth::forgetGuards();
        DB::purge('colony_scope_test');
        DB::setDefaultConnection($this->previousConnection);
        parent::tearDown();
    }

    public function test_super_admin_retains_full_colony_access_without_assignments(): void
    {
        $this->createColony(10, 'Indore');
        $this->createColony(11, 'Bhopal');
        $superAdmin = $this->createSuperAdmin(1);

        $this->assertSame([10, 11], $this->scopedColonyIds($superAdmin));
    }

    public function test_staff_with_one_assigned_colony_only_sees_that_colony(): void
    {
        $this->createColony(10, 'Indore');
        $this->createColony(11, 'Bhopal');
        $staff = $this->createStaff(2);
        $this->assign($staff, 'colony', '10');

        $this->assertSame([10], $this->scopedColonyIds($staff));
    }

    public function test_staff_with_multiple_assigned_colonies_only_sees_those_colonies(): void
    {
        $this->createColony(10, 'Indore');
        $this->createColony(11, 'Bhopal');
        $this->createColony(12, 'Ujjain');
        $staff = $this->createStaff(2);
        $this->assign($staff, 'colony', '10');
        $this->assign($staff, 'colony', '12');

        $this->assertSame([10, 12], $this->scopedColonyIds($staff));
    }

    public function test_staff_with_city_assignment_only_sees_colonies_in_that_city(): void
    {
        $this->createColony(10, 'Indore');
        $this->createColony(11, 'Bhopal');
        $this->createColony(12, 'Indore');
        $staff = $this->createStaff(2);
        $this->assign($staff, 'city', 'Indore');

        $this->assertSame([10, 12], $this->scopedColonyIds($staff));
    }

    public function test_staff_with_zero_assignments_sees_no_colonies_or_leads(): void
    {
        $this->createColony(10, 'Indore');
        $this->createEnquiry(20, 10, '5551000001', 'allowed@example.test');
        $staff = $this->createStaff(2);

        $this->assertSame([], $this->scopedColonyIds($staff));
        $allowedColonies = Colony::query()->forStaff($staff)->select('colonies.id');
        $this->assertSame(0, ColonyEnquiry::whereIn('colony_id', $allowedColonies)->count());
    }

    public function test_staff_cannot_open_a_colony_assigned_to_another_staff_member(): void
    {
        $this->createOwner(9);
        $this->createColony(10, 'Indore', 9);
        $this->createColony(11, 'Bhopal', 9);
        $this->createStaff(2);
        $this->createStaff(3);
        $this->assign(User::findOrFail(2), 'colony', '10');
        $this->assign(User::findOrFail(3), 'colony', '11');
        Auth::setUser(User::findOrFail(2));

        $controller = app(AdminColonyController::class);
        $this->expectException(ModelNotFoundException::class);
        $controller->show(Colony::findOrFail(11));
    }

    public function test_colony_detail_does_not_pass_buyer_pii_without_leads_view_permission(): void
    {
        $this->createOwner(9);
        $this->createColony(10, 'Indore', 9);
        $this->createEnquiry(20, 10, '5551000001', 'buyer@example.test');
        $staff = $this->createStaff(2);
        $this->assign($staff, 'colony', '10');
        Auth::setUser($staff);

        $view = app(AdminColonyController::class)->show(Colony::findOrFail(10));
        $this->assertTrue($view->getData()['enquiries']->isEmpty());
        $this->assertFalse($view->getData()['canViewLeads']);
    }

    public function test_staff_lead_export_contains_pii_only_for_assigned_colonies(): void
    {
        $this->createOwner(9);
        $this->createColony(10, 'Indore', 9);
        $this->createColony(11, 'Bhopal', 9);
        $this->createEnquiry(20, 10, '5551000001', 'assigned@example.test');
        $this->createEnquiry(21, 11, '5551000002', 'other@example.test');
        $staff = $this->createStaff(2);
        $this->assign($staff, 'colony', '10');
        Auth::setUser($staff);

        $response = app(AdminColonyController::class)->exportLeads(request());
        ob_start();
        $response->sendContent();
        $csv = ob_get_clean();

        $this->assertStringContainsString('5551000001', $csv);
        $this->assertStringContainsString('assigned@example.test', $csv);
        $this->assertStringNotContainsString('5551000002', $csv);
        $this->assertStringNotContainsString('other@example.test', $csv);
    }

    private function createSuperAdmin(int $id): User
    {
        DB::table('users')->insert([
            'id' => $id,
            'name' => 'Super Admin',
            'role' => 'admin',
            'admin_role_id' => null,
            'is_staff_active' => true,
        ]);

        return User::findOrFail($id);
    }

    private function createStaff(int $id): User
    {
        DB::table('users')->insert([
            'id' => $id,
            'name' => "Staff {$id}",
            'role' => 'admin',
            'admin_role_id' => 1,
            'is_staff_active' => true,
        ]);

        return User::findOrFail($id);
    }

    private function createOwner(int $id): void
    {
        DB::table('users')->insert([
            'id' => $id,
            'name' => "Owner {$id}",
            'role' => 'colony_owner',
            'is_staff_active' => false,
        ]);
    }

    private function createColony(int $id, string $city, int $ownerId = 9): void
    {
        DB::table('colonies')->insert([
            'id' => $id,
            'user_id' => $ownerId,
            'city' => $city,
            'name' => "Colony {$id}",
            'slug' => "colony-{$id}",
            'status' => 'active',
            'is_verified' => true,
            'verification_status' => 'verified',
        ]);
    }

    private function createEnquiry(int $id, int $colonyId, string $phone, string $email): void
    {
        DB::table('colony_enquiries')->insert([
            'id' => $id,
            'colony_id' => $colonyId,
            'name' => "Buyer {$id}",
            'phone' => $phone,
            'email' => $email,
            'intent' => 'callback',
            'status' => 'new',
        ]);
    }

    private function assign(User $staff, string $type, string $value): void
    {
        DB::table('staff_assignments')->insert([
            'user_id' => $staff->id,
            'scope_type' => $type,
            'scope_value' => $value,
        ]);
    }

    private function scopedColonyIds(User $staff): array
    {
        return Colony::query()->forStaff($staff)->orderBy('id')->pluck('id')->map(fn ($id) => (int) $id)->all();
    }
}

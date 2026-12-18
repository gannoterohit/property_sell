<?php

namespace Tests\Feature;

use App\Http\Middleware\AdminPermission;
use App\Models\AdminRole;
use App\Models\Colony;
use App\Models\ColonyEnquiry;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use ReflectionMethod;
use Tests\TestCase;

class ColonyPromotionRulesTest extends TestCase
{
    public function test_colony_moderation_routes_use_separate_permissions(): void
    {
        $this->assertSame('colonies.create', $this->permissionFor('admin.colonies.store', 'POST'));
        $this->assertSame('colonies.edit', $this->permissionFor('admin.colonies.update', 'PUT'));
        $this->assertSame('colonies.approve', $this->permissionFor('admin.colonies.approve', 'POST'));
        $this->assertSame('colonies.reject', $this->permissionFor('admin.colonies.reject', 'POST'));
        $this->assertSame('colonies.publish', $this->permissionFor('admin.colonies.toggle-status', 'POST'));
    }

    public function test_lead_management_routes_use_leads_permission_and_export_is_separate(): void
    {
        $this->assertSame('leads.view', $this->permissionFor('admin.colonies.leads', 'GET'));
        $this->assertSame('leads.manage', $this->permissionFor('admin.colonies.leads.status', 'POST'));
        $this->assertSame('leads.export', $this->permissionFor('admin.colonies.leads.export', 'GET'));
    }

    public function test_legacy_colony_crud_permission_does_not_grant_approval_or_rejection(): void
    {
        $staff = new User(['role' => 'admin', 'is_staff_active' => true, 'admin_role_id' => 1]);
        $staff->setRelation('adminRole', new AdminRole([
            'slug' => 'listing_manager',
            'permissions' => ['listings.manage'],
        ]));

        $this->assertTrue($staff->hasAdminPermission('colonies.create'));
        $this->assertTrue($staff->hasAdminPermission('colonies.edit'));
        $this->assertFalse($staff->hasAdminPermission('colonies.approve'));
        $this->assertFalse($staff->hasAdminPermission('colonies.reject'));
    }

    public function test_legacy_lead_statuses_are_presented_using_the_canonical_values(): void
    {
        $enquiry = new ColonyEnquiry();

        $this->assertSame('contacted', $enquiry->getStatusAttribute('interested'));
        $this->assertSame('site_visit_scheduled', $enquiry->getStatusAttribute('visit_scheduled'));
        $this->assertSame(['new', 'contacted', 'site_visit_scheduled', 'converted', 'lost'], ColonyEnquiry::LEAD_STATUSES);
    }

    public function test_public_colony_visibility_requires_active_verified_state_and_enabled_module(): void
    {
        Cache::put(Setting::CACHE_KEY, ['module_colonies_enabled' => '1']);
        $colony = new Colony([
            'status' => 'active',
            'is_verified' => true,
            'verification_status' => 'verified',
        ]);
        $this->assertTrue($colony->isPubliclyVisible());

        $colony->status = 'pending_verification';
        $this->assertFalse($colony->isPubliclyVisible());
        $colony->status = 'active';
        $colony->verification_status = 'pending';
        $this->assertFalse($colony->isPubliclyVisible());
        $colony->verification_status = 'verified';
        $colony->is_verified = false;
        $this->assertFalse($colony->isPubliclyVisible());

        Cache::put(Setting::CACHE_KEY, ['module_colonies_enabled' => '0']);
        $colony->is_verified = true;
        $this->assertFalse($colony->isPubliclyVisible());
        Cache::forget(Setting::CACHE_KEY);
    }

    public function test_only_the_owning_colony_owner_can_preview_a_private_colony(): void
    {
        $colony = new Colony(['user_id' => 42]);

        $owner = (new User())->forceFill(['id' => 42, 'role' => 'colony_owner']);
        $otherOwner = (new User())->forceFill(['id' => 99, 'role' => 'colony_owner']);
        $broker = (new User())->forceFill(['id' => 42, 'role' => 'broker']);

        $this->assertTrue($colony->mayPreviewAs($owner));
        $this->assertFalse($colony->mayPreviewAs($otherOwner));
        $this->assertFalse($colony->mayPreviewAs($broker));
    }

    public function test_disabling_colonies_module_also_disables_private_previews(): void
    {
        Cache::put(Setting::CACHE_KEY, ['module_colonies_enabled' => '0']);
        $colony = new Colony(['user_id' => 42]);
        $owner = (new User())->forceFill(['id' => 42, 'role' => 'colony_owner']);

        $this->assertFalse($colony->mayPreviewAs($owner));

        Cache::forget(Setting::CACHE_KEY);
    }

    private function permissionFor(string $routeName, string $method): ?string
    {
        $route = Route::getRoutes()->getByName($routeName);
        $this->assertNotNull($route, "Expected route {$routeName} to be registered.");

        $request = Request::create('/test', $method);
        $request->setRouteResolver(fn () => $route);
        $middleware = new AdminPermission();
        $resolver = new ReflectionMethod($middleware, 'permissionFor');
        $resolver->setAccessible(true);

        return $resolver->invoke($middleware, $request);
    }
}

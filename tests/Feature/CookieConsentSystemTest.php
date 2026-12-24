<?php

namespace Tests\Feature;

use App\Models\AdminRole;
use App\Models\CookieCategory;
use App\Models\CookieConsentLog;
use App\Models\CookieEntry;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\CookieManagementSeeder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CookieConsentSystemTest extends TestCase
{
    private string $previousConnection;

    protected function setUp(): void
    {
        parent::setUp();

        $this->previousConnection = DB::getDefaultConnection();
        config(['database.connections.cookie_consent_test' => [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
            'foreign_key_constraints' => false,
        ]]);
        DB::purge('cookie_consent_test');
        DB::setDefaultConnection('cookie_consent_test');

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
        Schema::create('staff_assignments', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('scope_type');
            $table->string('scope_value');
            $table->timestamps();
        });
        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('role')->default('user');
            $table->boolean('is_blocked')->default(false);
            $table->boolean('is_staff_active')->default(true);
            $table->unsignedBigInteger('admin_role_id')->nullable();
            $table->timestamp('force_logout_at')->nullable();
            $table->string('avatar')->nullable();
            $table->string('referral_code')->nullable();
            $table->string('broker_verification_status')->nullable();
            $table->boolean('is_broker_active')->default(true);
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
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
        Schema::create('admin_notifications', function (Blueprint $table): void {
            $table->id();
            $table->string('type')->nullable();
            $table->string('title')->nullable();
            $table->text('message')->nullable();
            $table->boolean('is_read')->default(false);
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
            $table->string('group')->default('room_type');
            $table->string('name');
            $table->string('value')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
        Schema::create('rooms', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('broker_id')->nullable();
            $table->unsignedBigInteger('property_type_id')->nullable();
            $table->unsignedBigInteger('property_category_id')->nullable();
            $table->unsignedBigInteger('room_type_option_id')->nullable();
            $table->unsignedBigInteger('furnishing_option_id')->nullable();
            $table->unsignedBigInteger('tenant_option_id')->nullable();
            $table->string('slug')->nullable();
            $table->string('title')->nullable();
            $table->string('city')->nullable();
            $table->text('landmarks')->nullable();
            $table->string('purpose')->default('rent');
            $table->string('photo')->nullable();
            $table->string('status')->default('active');
            $table->string('listing_status')->default('approved');
            $table->string('moderation_status')->default('normal');
            $table->boolean('listing_fee_paid')->default(true);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('colonies', function (Blueprint $table): void {
            $table->id();
            $table->string('slug')->nullable();
            $table->string('status')->default('approved');
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('cms_pages', function (Blueprint $table): void {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('category')->default('legal');
            $table->string('status')->default('published');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
        Schema::create('cities', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_default')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
        Schema::create('blogs', function (Blueprint $table): void {
            $table->id();
            $table->string('slug')->unique();
            $table->string('status')->default('published');
            $table->timestamps();
        });
        Schema::create('cookie_categories', function (Blueprint $table): void {
            $table->id();
            $table->string('key', 64)->unique();
            $table->string('name', 120);
            $table->text('description')->nullable();
            $table->boolean('is_essential')->default(false);
            $table->boolean('is_enabled')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
        Schema::create('cookie_entries', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('cookie_category_id');
            $table->string('name', 120);
            $table->string('provider', 120)->nullable();
            $table->text('purpose');
            $table->string('duration', 80)->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
        Schema::create('cookie_consent_logs', function (Blueprint $table): void {
            $table->id();
            $table->string('consent_id', 64)->index();
            $table->string('status', 32)->index();
            $table->json('categories');
            $table->string('policy_version', 32)->index();
            $table->timestamp('consented_at');
            $table->timestamp('expires_at')->nullable()->index();
            $table->timestamps();
        });

        Setting::clearCache();
        CookieCategory::clearCache();
        $this->seed(CookieManagementSeeder::class);
    }

    protected function tearDown(): void
    {
        DB::setDefaultConnection($this->previousConnection);
        DB::purge('cookie_consent_test');
        parent::tearDown();
    }

    public function test_cookie_policy_page_loads_with_categories_and_inventory(): void
    {
        $response = $this->get(route('cookie-policy'));

        $response->assertStatus(200)
            ->assertSee('Cookie Policy')
            ->assertSee('Essential Cookies')
            ->assertSee('Functional Cookies')
            ->assertSee('Analytics Cookies')
            ->assertSee('Marketing Cookies')
            ->assertSee('apnanest_cookie_consent')
            ->assertSee('Manage Cookie Settings');
    }

    public function test_accept_all_reject_optional_and_custom_consent_endpoints_work(): void
    {
        $accept = $this->postJson(route('cookie-consent.store'), [
            'functional' => true,
            'analytics' => true,
            'marketing' => true,
            'performance' => true,
        ]);

        $accept->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('consent.status', 'accepted_all')
            ->assertJsonPath('consent.essential', true)
            ->assertJsonPath('consent.analytics', true)
            ->assertJsonPath('consent.performance', true)
            ->assertCookie('apnanest_cookie_consent');

        $reject = $this->postJson(route('cookie-consent.store'), [
            'functional' => false,
            'analytics' => false,
            'marketing' => false,
            'performance' => false,
        ]);

        $reject->assertOk()
            ->assertJsonPath('consent.status', 'rejected_optional')
            ->assertJsonPath('consent.essential', true)
            ->assertJsonPath('consent.analytics', false)
            ->assertJsonPath('consent.marketing', false);

        $custom = $this->postJson(route('cookie-consent.store'), [
            'functional' => true,
            'analytics' => false,
            'marketing' => false,
        ]);

        $custom->assertOk()
            ->assertJsonPath('consent.status', 'custom')
            ->assertJsonPath('consent.functional', true)
            ->assertJsonPath('consent.analytics', false);

        $this->assertEquals(3, CookieConsentLog::count());
    }

    public function test_policy_version_and_expiry_days_update_public_config(): void
    {
        Setting::set('cookie_policy_version', '2.1');
        Setting::set('cookie_consent_days', '90');
        CookieCategory::clearCache();

        $config = CookieCategory::publicConfig();

        $this->assertSame('2.1', $config['policy_version']);
        $this->assertSame(90, $config['consent_days']);
    }

    public function test_admin_cookie_permissions_and_crud_work(): void
    {
        $limitedRole = AdminRole::create([
            'name' => 'Limited Viewer',
            'slug' => 'limited-viewer-ck',
            'permissions' => ['dashboard.view'],
            'is_system' => false,
        ]);

        $limitedAdmin = User::create([
            'name' => 'Limited Admin',
            'email' => 'limited-ck@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'is_staff_active' => true,
            'is_blocked' => false,
            'admin_role_id' => $limitedRole->id,
        ]);

        $this->actingAs($limitedAdmin)
            ->get(route('admin.cookies.index'))
            ->assertStatus(403);

        $cookieRole = AdminRole::create([
            'name' => 'Cookie Manager',
            'slug' => 'cookie-manager-ck',
            'permissions' => [
                'cookie-settings.view',
                'cookie-settings.edit',
                'cookie-categories.manage',
                'cookie-policy.manage',
                'cookie-consents.view',
            ],
            'is_system' => false,
        ]);

        $cookieAdmin = User::create([
            'name' => 'Cookie Admin',
            'email' => 'cookie-admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'is_staff_active' => true,
            'is_blocked' => false,
            'admin_role_id' => $cookieRole->id,
        ]);

        $this->actingAs($cookieAdmin)
            ->get(route('admin.cookies.index'))
            ->assertStatus(200)
            ->assertSee('Cookie Consent &amp; Policy Management', false);

        // Essential category cannot be disabled
        $essential = CookieCategory::where('key', 'essential')->firstOrFail();
        $this->actingAs($cookieAdmin)
            ->put(route('admin.cookies.categories.update', $essential), [
                'name' => 'Essential Cookies',
                'description' => 'Required cookies.',
                'is_enabled' => 0,
            ])
            ->assertRedirect();
        $this->assertTrue($essential->fresh()->is_enabled);

        // Add & delete custom cookie entry
        $analytics = CookieCategory::where('key', 'analytics')->firstOrFail();
        $this->actingAs($cookieAdmin)
            ->post(route('admin.cookies.entries.store'), [
                'cookie_category_id' => $analytics->id,
                'name' => '_test_analytics',
                'provider' => 'Test Tool',
                'purpose' => 'Automated test cookie',
                'duration' => '30 days',
                'is_active' => 1,
            ])
            ->assertRedirect();

        $entry = CookieEntry::where('name', '_test_analytics')->first();
        $this->assertNotNull($entry);

        $this->actingAs($cookieAdmin)
            ->delete(route('admin.cookies.entries.destroy', $entry))
            ->assertRedirect();
        $this->assertNull(CookieEntry::find($entry->id));
    }

    public function test_sitemap_includes_cookie_policy_url(): void
    {
        $html = $this->get(route('seo.html-sitemap'));
        $html->assertStatus(200)
            ->assertSee('HTML Sitemap')
            ->assertSee('/cookie-policy');

        $response = $this->get(route('sitemap'));
        $response->assertStatus(200)
            ->assertSee('/cookie-policy')
            ->assertSee('/sitemap');
    }

    public function test_google_consent_mode_v2_defaults_denied_and_performance_category_seeded(): void
    {
        $this->assertNotNull(CookieCategory::where('key', 'performance')->first());

        $response = $this->get(route('cookie-policy'));
        $response->assertStatus(200)
            ->assertSee("gtag('consent', 'default'", false)
            ->assertSee("analytics_storage: 'denied'", false)
            ->assertSee("ad_storage: 'denied'", false)
            ->assertSee("ad_user_data: 'denied'", false)
            ->assertSee("ad_personalization: 'denied'", false)
            ->assertSee('Performance Cookies')
            ->assertSee('data-cookie-open-prefs', false);
    }

    public function test_admin_can_export_consents_csv_and_unauthorized_is_blocked(): void
    {
        $limitedRole = AdminRole::create([
            'name' => 'Limited CSV Viewer',
            'slug' => 'limited-csv-ck',
            'permissions' => ['dashboard.view'],
            'is_system' => false,
        ]);

        $limitedAdmin = User::create([
            'name' => 'No Export Admin',
            'email' => 'no-export@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'is_staff_active' => true,
            'is_blocked' => false,
            'admin_role_id' => $limitedRole->id,
        ]);

        $this->actingAs($limitedAdmin)
            ->get(route('admin.cookies.export'))
            ->assertStatus(403);

        $cookieRole = AdminRole::create([
            'name' => 'Cookie Exporter',
            'slug' => 'cookie-exporter-ck',
            'permissions' => ['cookie-consents.view'],
            'is_system' => false,
        ]);

        $cookieAdmin = User::create([
            'name' => 'Export Admin',
            'email' => 'export-admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'is_staff_active' => true,
            'is_blocked' => false,
            'admin_role_id' => $cookieRole->id,
        ]);

        $this->postJson(route('cookie-consent.store'), [
            'functional' => true,
            'analytics' => false,
            'marketing' => false,
            'performance' => true,
        ])->assertOk();

        $csv = $this->actingAs($cookieAdmin)
            ->get(route('admin.cookies.export', ['range' => 'all']));
        $csv->assertStatus(200);
        $this->assertStringContainsString('text/csv', (string) $csv->headers->get('content-type'));
    }
}

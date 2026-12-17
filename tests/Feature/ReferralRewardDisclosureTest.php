<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\BusinessSettingsController;
use App\Http\Controllers\Api\ApiDashboardController;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class ReferralRewardDisclosureTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('users');
        Schema::create('users', function ($table): void {
            $table->id();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('referral_code')->nullable();
            $table->unsignedBigInteger('referred_by_id')->nullable();
            $table->boolean('is_blocked')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::dropIfExists('settings');
        Schema::create('settings', function ($table): void {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('type')->default('text');
            $table->string('group')->default('general');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function test_referral_preview_reports_the_configured_joiner_reward(): void
    {
        Cache::put(Setting::CACHE_KEY, [
            'referral_enabled' => '1',
            'referral_joiner_unlocks' => '3',
        ]);
        DB::table('users')->insert([
            'name' => 'Referrer',
            'referral_code' => 'REF123',
            'is_blocked' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->getJson('/api/v1/referral/REF123')
            ->assertOk()
            ->assertJsonPath('data.join_reward', 3)
            ->assertJsonPath('data.message', 'Register with this code to receive 3 free contact unlocks!');
    }

    public function test_referral_dashboard_reports_the_same_reward_for_both_participants(): void
    {
        Cache::put(Setting::CACHE_KEY, [
            'referral_enabled' => '1',
            'referral_referrer_unlocks' => '5',
            'referral_joiner_unlocks' => '2',
        ]);
        $id = DB::table('users')->insertGetId([
            'name' => 'Referrer',
            'referral_code' => 'REF123',
            'is_blocked' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $user = new User();
        $user->id = $id;
        $user->referral_code = 'REF123';
        Auth::login($user);

        $response = app(ApiDashboardController::class)->referralStats();
        $data = $response->getData(true)['data']['rewards'];

        $this->assertSame(5, $data['refer_reward']);
        $this->assertSame(2, $data['join_reward']);
    }

    public function test_admin_can_save_separate_referral_unlock_rewards_within_the_allowed_range(): void
    {
        $request = Request::create('/admin/maintenance', 'POST', [
            'referral_referrer_unlocks' => '0',
            'referral_joiner_unlocks' => '20',
        ]);
        $request->headers->set('Accept', 'application/json');

        $response = app(BusinessSettingsController::class)->updateMaintenance($request);

        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame('0', Setting::get('referral_referrer_unlocks'));
        $this->assertSame('20', Setting::get('referral_joiner_unlocks'));
    }

    public function test_admin_cannot_save_a_referral_reward_above_the_allowed_range(): void
    {
        $request = Request::create('/admin/maintenance', 'POST', [
            'referral_referrer_unlocks' => '21',
        ]);

        try {
            app(BusinessSettingsController::class)->updateMaintenance($request);
            $this->fail('The reward limit should be validated.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('referral_referrer_unlocks', $exception->errors());
        }
    }
}

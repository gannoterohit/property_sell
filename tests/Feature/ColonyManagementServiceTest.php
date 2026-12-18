<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use App\Services\ColonyManagementService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ColonyManagementServiceTest extends TestCase
{
    private string $previousConnection;

    protected function setUp(): void
    {
        parent::setUp();
        $this->previousConnection = DB::getDefaultConnection();
        config(['database.connections.colony_management_test' => [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
            'foreign_key_constraints' => true,
        ]]);
        DB::purge('colony_management_test');
        DB::setDefaultConnection('colony_management_test');

        Schema::create('colonies', function ($table): void {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('city_id')->nullable();
            $table->string('name');
            $table->string('slug');
            $table->string('locality')->nullable();
            $table->string('city')->nullable();
            $table->string('project_type')->nullable();
            $table->string('status');
            $table->boolean('is_verified');
            $table->string('verification_status');
            $table->boolean('is_featured')->default(false);
            $table->softDeletes();
            $table->timestamps();
        });
        Schema::create('rooms', function ($table): void {
            $table->id();
            $table->unsignedBigInteger('colony_id')->nullable();
            $table->softDeletes();
        });
        Cache::put(Setting::CACHE_KEY, ['module_colonies_enabled' => '1']);
    }

    protected function tearDown(): void
    {
        Auth::forgetGuards();
        Cache::forget(Setting::CACHE_KEY);
        DB::purge('colony_management_test');
        DB::setDefaultConnection($this->previousConnection);
        parent::tearDown();
    }

    public function test_city_dropdown_or_filter_cannot_bypass_public_approval_conditions(): void
    {
        $this->colony(1, 1, 'Indore', 'active', true, 'verified');
        $this->colony(2, 2, 'Bhopal', 'active', true, 'verified');
        $this->colony(3, 3, 'Bhopal', 'pending_verification', false, 'pending');

        $items = app(ColonyManagementService::class)->getColoniesForCity('Bhopal', 1);

        $this->assertEqualsCanonicalizing([1, 2], array_column($items, 'id'));
    }

    public function test_owner_duplicate_check_does_not_disclose_other_owners_private_submissions(): void
    {
        $this->colony(1, 7, 'Indore', 'active', true, 'verified', 10);
        $this->colony(2, 7, 'Indore', 'pending_verification', false, 'pending', 20);
        $this->colony(3, 7, 'Indore', 'pending_verification', false, 'pending', 42);
        Auth::setUser((new User())->forceFill(['id' => 42, 'role' => 'colony_owner']));

        $duplicates = app(ColonyManagementService::class)->findDuplicates('Green Valley', 'Indore', 7);

        $this->assertEqualsCanonicalizing([1, 3], array_column($duplicates, 'id'));
    }

    private function colony(int $id, int $cityId, string $city, string $status, bool $verified, string $verificationStatus, int $ownerId = 10): void
    {
        DB::table('colonies')->insert([
            'id' => $id,
            'user_id' => $ownerId,
            'city_id' => $cityId,
            'name' => 'Green Valley',
            'slug' => "green-valley-{$id}",
            'locality' => 'Central',
            'city' => $city,
            'project_type' => 'plotted_development',
            'status' => $status,
            'is_verified' => $verified,
            'verification_status' => $verificationStatus,
        ]);
    }
}

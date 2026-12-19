<?php

namespace Tests\Feature;

use App\Models\Room;
use App\Models\Setting;
use App\Models\User;
use App\Services\RoomManagementService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class AdminRoomReassignmentTest extends TestCase
{
    private string $previousConnection;

    protected function setUp(): void
    {
        parent::setUp();

        $this->previousConnection = DB::getDefaultConnection();
        config(['database.connections.room_reassign_test' => [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
            'foreign_key_constraints' => false,
        ]]);
        DB::purge('room_reassign_test');
        DB::setDefaultConnection('room_reassign_test');

        Schema::create('settings', function (Blueprint $table): void {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });
        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('email')->nullable()->unique();
            $table->string('password')->nullable();
            $table->string('role')->default('user');
            $table->boolean('is_staff_active')->default(true);
            $table->boolean('is_blocked')->default(false);
            $table->string('referral_code')->nullable();
            $table->softDeletes();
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
        Schema::create('colonies', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('name');
            $table->softDeletes();
            $table->timestamps();
        });
        Schema::create('rooms', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('broker_id')->nullable();
            $table->unsignedBigInteger('colony_id')->nullable();
            $table->string('title');
            $table->string('slug')->nullable();
            $table->text('description')->nullable();
            $table->string('purpose')->default('rent');
            $table->decimal('rent', 12, 2)->nullable();
            $table->decimal('price', 12, 2)->nullable();
            $table->string('listed_by')->default('owner');
            $table->string('listing_type')->default('owner');
            $table->decimal('broker_fee', 12, 2)->default(0);
            $table->string('city')->default('Indore');
            $table->string('address')->default('MG Road');
            $table->decimal('area_sqft', 10, 2)->nullable();
            $table->string('status')->default('active');
            $table->string('listing_status')->default('approved');
            $table->json('photos')->nullable();
            $table->string('photo')->nullable();
            $table->string('video')->nullable();
            $table->json('features')->nullable();
            $table->json('amenities')->nullable();
            $table->json('landmarks')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Setting::updateOrCreate(['key' => 'broker_module_enabled'], ['value' => '1']);
        Setting::updateOrCreate(['key' => 'module_rent_enabled'], ['value' => '1']);
        Setting::updateOrCreate(['key' => 'module_sell_enabled'], ['value' => '1']);
        if (method_exists(Setting::class, 'clearCache')) {
            Setting::clearCache();
        }
    }

    protected function tearDown(): void
    {
        DB::setDefaultConnection($this->previousConnection);
        DB::purge('room_reassign_test');
        parent::tearDown();
    }

    public function test_admin_reassigns_room_from_owner_to_broker_and_syncs_ownership(): void
    {
        $owner = User::create(['name' => 'Owner One', 'email' => 'o1@example.test', 'role' => 'owner']);
        $broker = User::create(['name' => 'Broker One', 'email' => 'b1@example.test', 'role' => 'broker']);
        $colonyId = DB::table('colonies')->insertGetId(['user_id' => $owner->id, 'name' => 'Colony X']);

        $room = Room::create([
            'user_id' => $owner->id,
            'broker_id' => null,
            'colony_id' => $colonyId,
            'title' => '2BHK Flat',
            'description' => 'Clean spacious flat',
            'purpose' => 'rent',
            'rent' => 12000,
            'listed_by' => 'owner',
            'listing_type' => 'owner',
            'broker_fee' => 0,
        ]);

        $service = app(RoomManagementService::class);
        $request = Request::create('/admin/rooms/'.$room->id.'/update', 'PUT', [
            'owner_id' => $broker->id,
            'broker_fee' => 5000,
        ]);

        $updated = $service->updateRoom($room, [
            'user_id' => $broker->id,
            'title' => '2BHK Flat',
            'description' => 'Clean spacious flat',
            'purpose' => 'rent',
            'rent' => 12000,
            'broker_fee' => 5000,
        ], $request, true);

        $updated->refresh();
        $this->assertSame($broker->id, (int) $updated->user_id);
        $this->assertSame($broker->id, (int) $updated->broker_id);
        $this->assertSame('broker', $updated->listed_by);
        $this->assertSame('broker', $updated->listing_type);
        $this->assertEquals(5000, (float) $updated->broker_fee);
        $this->assertNull($updated->colony_id);

        // Correct dashboard scoping
        $this->assertSame(0, Room::where('user_id', $owner->id)->count());
        $this->assertSame(1, $broker->brokerProperties()->count());
        $this->assertSame('rent', $updated->purpose);
    }

    public function test_admin_reassigns_room_from_broker_to_owner_and_syncs_ownership(): void
    {
        $owner = User::create(['name' => 'Owner Two', 'email' => 'o2@example.test', 'role' => 'owner']);
        $broker = User::create(['name' => 'Broker Two', 'email' => 'b2@example.test', 'role' => 'broker']);
        $colonyId = DB::table('colonies')->insertGetId(['user_id' => $owner->id, 'name' => 'Colony Y']);

        $room = Room::create([
            'user_id' => $broker->id,
            'broker_id' => $broker->id,
            'colony_id' => null,
            'title' => '3BHK House',
            'description' => 'Independent house for sale',
            'purpose' => 'sell',
            'price' => 4500000,
            'listed_by' => 'broker',
            'listing_type' => 'broker',
            'broker_fee' => 25000,
        ]);

        $service = app(RoomManagementService::class);
        $request = Request::create('/admin/rooms/'.$room->id.'/update', 'PUT', [
            'owner_id' => $owner->id,
            'colony_id' => $colonyId,
        ]);

        $updated = $service->updateRoom($room, [
            'user_id' => $owner->id,
            'colony_id' => $colonyId,
            'title' => '3BHK House',
            'description' => 'Independent house for sale',
            'purpose' => 'sell',
            'price' => 4500000,
        ], $request, true);

        $updated->refresh();
        $this->assertSame($owner->id, (int) $updated->user_id);
        $this->assertNull($updated->broker_id);
        $this->assertSame('owner', $updated->listed_by);
        $this->assertSame('owner', $updated->listing_type);
        $this->assertEquals(0, (float) $updated->broker_fee);
        $this->assertSame($colonyId, (int) $updated->colony_id);

        // Correct dashboard scoping
        $this->assertSame(1, Room::where('user_id', $owner->id)->count());
        $this->assertSame(0, $broker->brokerProperties()->count());
        $this->assertSame('sell', $updated->purpose);
    }

    public function test_blocks_admin_reassignment_to_broker_when_broker_module_is_off(): void
    {
        $owner = User::create(['name' => 'Owner Three', 'email' => 'o3@example.test', 'role' => 'owner']);
        $broker = User::create(['name' => 'Broker Three', 'email' => 'b3@example.test', 'role' => 'broker']);

        $room = Room::create([
            'user_id' => $owner->id,
            'broker_id' => null,
            'title' => 'Studio Room',
            'description' => 'Cozy room',
            'purpose' => 'rent',
            'rent' => 7000,
            'listed_by' => 'owner',
            'listing_type' => 'owner',
        ]);

        Setting::updateOrCreate(['key' => 'broker_module_enabled'], ['value' => '0']);
        if (method_exists(Setting::class, 'clearCache')) {
            Setting::clearCache();
        }

        $service = app(RoomManagementService::class);
        $request = Request::create('/admin/rooms/'.$room->id.'/update', 'PUT', [
            'owner_id' => $broker->id,
        ]);

        $this->expectException(ValidationException::class);
        $service->updateRoom($room, [
            'user_id' => $broker->id,
            'title' => 'Studio Room',
            'description' => 'Cozy room',
            'purpose' => 'rent',
            'rent' => 7000,
        ], $request, true);
    }
}

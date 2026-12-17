<?php

namespace Tests\Feature;

use App\Http\Controllers\Api\ApiRoomController;
use App\Http\Controllers\RoomController;
use App\Models\Setting;
use App\Models\Room;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class GuestPropertyEnquiryTest extends TestCase
{
    public function test_guests_can_submit_property_enquiries_on_web_and_api(): void
    {
        $this->createEnquirySchema();

        foreach ([
            [
                'room_id' => 1,
                'name' => 'Web Guest',
                'phone' => '9876543210',
                'email' => 'web@example.com',
                'controller' => RoomController::class,
                'web' => true,
            ],
            [
                'room_id' => 2,
                'name' => 'API Guest',
                'phone' => '9123456789',
                'controller' => ApiRoomController::class,
                'web' => false,
            ],
        ] as $guest) {
            $request = Request::create(
                "/rooms/{$guest['room_id']}/enquire",
                'POST',
                [
                    'enquiry_type' => 'general',
                    'name' => $guest['name'],
                    'phone' => $guest['phone'],
                    'email' => $guest['email'] ?? null,
                ],
                [],
                [],
                ['HTTP_ACCEPT' => 'application/json']
            );

            if ($guest['web']) {
                $response = app($guest['controller'])->enquire($request, Room::findOrFail($guest['room_id']));
            } else {
                $response = app($guest['controller'])->enquire($request, $guest['room_id']);
            }

            $this->assertSame(200, $response->getStatusCode());
        }

        $this->assertDatabaseHas('enquiries', [
            'room_id' => 1,
            'user_id' => null,
            'guest_name' => 'Web Guest',
            'guest_phone' => '9876543210',
            'guest_email' => 'web@example.com',
        ]);
        $this->assertDatabaseHas('enquiries', [
            'room_id' => 2,
            'user_id' => null,
            'guest_name' => 'API Guest',
            'guest_phone' => '9123456789',
            'guest_email' => null,
        ]);
    }

    private function createEnquirySchema(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('role')->default('owner');
            $table->boolean('is_blocked')->default(false);
            $table->string('broker_verification_status')->nullable();
            $table->boolean('is_broker_active')->default(false);
            $table->softDeletes();
        });

        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('broker_id')->nullable();
            $table->unsignedBigInteger('property_type_id');
            $table->unsignedBigInteger('property_category_id')->nullable();
            $table->unsignedBigInteger('room_type_option_id')->nullable();
            $table->unsignedBigInteger('furnishing_option_id')->nullable();
            $table->unsignedBigInteger('tenant_option_id')->nullable();
            $table->string('listing_type')->nullable();
            $table->string('purpose')->default('rent');
            $table->string('status')->default('active');
            $table->string('listing_status')->default('approved');
            $table->boolean('listing_fee_paid')->default(true);
            $table->string('title');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('enquiries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedBigInteger('room_id');
            $table->unsignedBigInteger('payment_id')->nullable();
            $table->boolean('unlocked')->default(false);
            $table->timestamp('unlocked_at')->nullable();
            $table->string('status')->nullable();
            $table->text('notes')->nullable();
            $table->string('enquiry_type')->nullable();
            $table->date('preferred_date')->nullable();
            $table->string('preferred_time_slot')->nullable();
            $table->integer('offer_amount')->nullable();
            $table->boolean('need_home_loan')->default(false);
            $table->text('message')->nullable();
            $table->timestamps();
        });

        $migration = require database_path('migrations/2026_12_18_000001_allow_guest_property_enquiries.php');
        $migration->up();

        DB::table('users')->insert([
            'id' => 1,
            'name' => 'Property Owner',
            'email' => 'owner@example.com',
            'role' => 'owner',
            'is_blocked' => false,
            'is_broker_active' => false,
        ]);

        foreach ([1, 2] as $roomId) {
            DB::table('rooms')->insert([
                'id' => $roomId,
                'user_id' => 1,
                'property_type_id' => 1,
                'purpose' => 'rent',
                'status' => 'active',
                'listing_status' => 'approved',
                'listing_fee_paid' => true,
                'title' => 'Test property ' . $roomId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        Cache::put(Setting::CACHE_KEY, [
            'module_rent_enabled' => '1',
            'module_sell_enabled' => '1',
            'broker_module_enabled' => '1',
            'property_enquiry_enabled' => '1',
        ]);
        Cache::put('active_property_type_ids', [1]);
        Cache::put('public_property_category_ids', []);
        Cache::put('active_room_type_option_ids', []);
        Cache::put('active_furnishing_option_ids', []);
        Cache::put('active_tenant_option_ids', []);
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Expand rooms.status from strict enum to varchar(30) to support full real-estate lifecycle:
        // 'pending', 'active', 'inactive', 'booked', 'rented', 'sold', 'under_offer'
        if (Schema::hasTable('rooms') && Schema::hasColumn('rooms', 'status')) {
            DB::statement("ALTER TABLE `rooms` MODIFY `status` VARCHAR(30) NOT NULL DEFAULT 'pending'");
        }

        // 2. Add full real-estate enquiry / buyer lead fields to enquiries table
        if (Schema::hasTable('enquiries')) {
            Schema::table('enquiries', function (Blueprint $table) {
                if (!Schema::hasColumn('enquiries', 'enquiry_type')) {
                    $table->string('enquiry_type', 50)->default('contact_unlock')->after('status')->index();
                }
                if (!Schema::hasColumn('enquiries', 'preferred_date')) {
                    $table->date('preferred_date')->nullable()->after('enquiry_type');
                }
                if (!Schema::hasColumn('enquiries', 'preferred_time_slot')) {
                    $table->string('preferred_time_slot', 50)->nullable()->after('preferred_date');
                }
                if (!Schema::hasColumn('enquiries', 'offer_amount')) {
                    $table->unsignedBigInteger('offer_amount')->nullable()->after('preferred_time_slot');
                }
                if (!Schema::hasColumn('enquiries', 'need_home_loan')) {
                    $table->boolean('need_home_loan')->default(false)->after('offer_amount');
                }
                if (!Schema::hasColumn('enquiries', 'message')) {
                    $table->text('message')->nullable()->after('need_home_loan');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('enquiries')) {
            Schema::table('enquiries', function (Blueprint $table) {
                $columns = ['enquiry_type', 'preferred_date', 'preferred_time_slot', 'offer_amount', 'need_home_loan', 'message'];
                foreach ($columns as $column) {
                    if (Schema::hasColumn('enquiries', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
};

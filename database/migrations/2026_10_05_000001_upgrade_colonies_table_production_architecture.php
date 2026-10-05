<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations to upgrade colonies table for real-world production scalability.
     */
    public function up(): void
    {
        Schema::table('colonies', function (Blueprint $table) {
            // City relationship & Location hierarchy
            if (!Schema::hasColumn('colonies', 'city_id')) {
                $table->foreignId('city_id')->nullable()->after('user_id')->constrained('cities')->nullOnDelete();
            }
            if (!Schema::hasColumn('colonies', 'pincode')) {
                $table->string('pincode', 10)->nullable()->after('locality');
            }
            if (!Schema::hasColumn('colonies', 'sub_locality')) {
                $table->string('sub_locality', 150)->nullable()->after('locality');
            }

            // Infrastructure & Gated Specs
            if (!Schema::hasColumn('colonies', 'gated_campus')) {
                $table->boolean('gated_campus')->default(true)->after('sub_locality');
            }
            if (!Schema::hasColumn('colonies', 'road_type')) {
                $table->string('road_type', 50)->nullable()->after('road_width_ft'); // RCC Concrete, Damar / Tar, Paver Blocks
            }
            if (!Schema::hasColumn('colonies', 'internal_road_width_ft')) {
                $table->unsignedInteger('internal_road_width_ft')->nullable()->after('road_type');
            }
            if (!Schema::hasColumn('colonies', 'water_supply')) {
                $table->string('water_supply', 120)->nullable()->after('internal_road_width_ft'); // Narmada Line, Borewell, Overhead Tank
            }
            if (!Schema::hasColumn('colonies', 'electricity_type')) {
                $table->string('electricity_type', 80)->nullable()->after('water_supply'); // Underground Cabling, Overhead Line
            }
            if (!Schema::hasColumn('colonies', 'drainage_type')) {
                $table->string('drainage_type', 80)->nullable()->after('electricity_type'); // Underground Drainage, Septic
            }
            if (!Schema::hasColumn('colonies', 'maintenance_charges')) {
                $table->string('maintenance_charges', 100)->nullable()->after('drainage_type'); // e.g. ₹1.5/sqft/mo or ₹1,200/month
            }
            if (!Schema::hasColumn('colonies', 'launch_year')) {
                $table->unsignedSmallInteger('launch_year')->nullable()->after('possession_date');
            }
            if (!Schema::hasColumn('colonies', 'is_verified')) {
                $table->boolean('is_verified')->default(false)->after('is_featured');
            }
            if (!Schema::hasColumn('colonies', 'nearby_places')) {
                $table->json('nearby_places')->nullable()->after('specifications');
            }

            // Soft Deletes for preserving historical data & foreign keys
            if (!Schema::hasColumn('colonies', 'deleted_at')) {
                $table->softDeletes()->after('updated_at');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('colonies', function (Blueprint $table) {
            // Soft reverse
            if (Schema::hasColumn('colonies', 'city_id')) {
                $table->dropForeign(['city_id']);
                $table->dropColumn('city_id');
            }
            if (Schema::hasColumn('colonies', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('property_main_categories')) {
            Schema::create('property_main_categories', function (Blueprint $table) {
                $table->id();
                $table->string('key', 60)->unique();
                $table->string('label', 120);
                $table->string('subtitle', 255)->nullable();
                $table->string('icon', 60)->default('fa-house');
                $table->string('group_type', 32)->default('residential');
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        $now = now();
        $defaults = [
            [
                'key' => 'individual_accommodation',
                'label' => 'Individual Accommodation',
                'subtitle' => 'Room & PG (Single, Shared, Studio)',
                'icon' => 'fa-bed',
                'group_type' => 'residential',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'key' => 'complete_property',
                'label' => 'Complete Property',
                'subtitle' => 'Flat / Apartment & Independent House',
                'icon' => 'fa-house-chimney',
                'group_type' => 'residential',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'key' => 'commercial_space',
                'label' => 'Commercial Space',
                'subtitle' => 'Shop, Office, Showroom & Warehouse',
                'icon' => 'fa-store',
                'group_type' => 'commercial',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($defaults as $row) {
            DB::table('property_main_categories')->updateOrInsert(
                ['key' => $row['key']],
                array_merge($row, ['updated_at' => $now, 'created_at' => $now])
            );
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('property_main_categories');
    }
};

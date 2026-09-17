<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('rooms')) {
            Schema::table('rooms', function (Blueprint $table) {
                if (Schema::hasColumn('rooms', 'price')) {
                    $table->index('price', 'idx_rooms_price');
                }
                if (Schema::hasColumn('rooms', 'purpose') && Schema::hasColumn('rooms', 'price')) {
                    $table->index(['purpose', 'price'], 'idx_rooms_purpose_price');
                }
                if (Schema::hasColumn('rooms', 'city') && Schema::hasColumn('rooms', 'purpose') && Schema::hasColumn('rooms', 'rent')) {
                    $table->index(['city', 'purpose', 'rent'], 'idx_rooms_city_purpose_rent');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('rooms')) {
            Schema::table('rooms', function (Blueprint $table) {
                $table->dropIndex('idx_rooms_price');
                $table->dropIndex('idx_rooms_purpose_price');
                $table->dropIndex('idx_rooms_city_purpose_rent');
            });
        }
    }
};

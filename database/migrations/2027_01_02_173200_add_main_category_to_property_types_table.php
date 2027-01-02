<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('property_types', function (Blueprint $table) {
            if (!Schema::hasColumn('property_types', 'main_category')) {
                $table->string('main_category', 40)->nullable()->index()->after('module_scope');
            }
        });

        // Safe backfill preserving all existing IDs, slugs, rooms & relationships
        DB::table('property_types')->whereIn('slug', ['room', 'pg'])
            ->update(['main_category' => 'residential_room_pg']);
        DB::table('property_types')->where('slug', 'flat')
            ->update(['main_category' => 'flat_apartment']);
        DB::table('property_types')->where('slug', 'house')
            ->update(['main_category' => 'independent_house']);
        DB::table('property_types')->whereIn('slug', ['shop', 'office', 'showroom', 'warehouse'])
            ->update(['main_category' => 'commercial_space']);
    }

    public function down(): void
    {
        Schema::table('property_types', function (Blueprint $table) {
            if (Schema::hasColumn('property_types', 'main_category')) {
                $table->dropIndex(['main_category']);
                $table->dropColumn('main_category');
            }
        });
    }
};

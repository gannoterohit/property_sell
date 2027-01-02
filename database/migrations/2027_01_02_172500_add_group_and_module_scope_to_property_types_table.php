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
            if (!Schema::hasColumn('property_types', 'group_type')) {
                $table->string('group_type', 32)->default('residential')->after('slug');
            }
            if (!Schema::hasColumn('property_types', 'module_scope')) {
                $table->string('module_scope', 32)->default('rent')->after('group_type');
            }
        });

        // Initial dynamic backfill for existing rows (editable anytime from Admin Panel)
        DB::table('property_types')->whereIn('slug', ['room', 'pg', 'flat', 'house'])
            ->update(['group_type' => 'residential', 'module_scope' => 'both']);

        DB::table('property_types')->whereIn('slug', ['shop', 'office', 'showroom', 'warehouse'])
            ->update(['group_type' => 'commercial', 'module_scope' => 'both']);

        DB::table('property_types')->where('slug', 'plot-land')
            ->update(['group_type' => 'land', 'module_scope' => 'sell']);
    }

    public function down(): void
    {
        Schema::table('property_types', function (Blueprint $table) {
            $cols = array_filter(['group_type', 'module_scope'], fn ($c) => Schema::hasColumn('property_types', $c));
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};

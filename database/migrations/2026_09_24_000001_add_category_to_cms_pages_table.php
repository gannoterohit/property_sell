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
        if (!Schema::hasColumn('cms_pages', 'category')) {
            Schema::table('cms_pages', function (Blueprint $table) {
                $table->string('category', 50)->default('legal')->after('template');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('cms_pages', 'category')) {
            Schema::table('cms_pages', function (Blueprint $table) {
                $table->dropColumn('category');
            });
        }
    }
};

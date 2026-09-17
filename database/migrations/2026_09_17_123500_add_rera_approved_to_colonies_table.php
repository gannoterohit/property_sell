<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('colonies', function (Blueprint $table) {
            if (!Schema::hasColumn('colonies', 'rera_approved')) {
                $table->boolean('rera_approved')->default(false)->after('rera_number');
            }
            if (!Schema::hasColumn('colonies', 'meta_title')) {
                $table->string('meta_title', 255)->nullable()->after('views_count');
            }
            if (!Schema::hasColumn('colonies', 'meta_description')) {
                $table->string('meta_description', 300)->nullable()->after('meta_title');
            }
        });
    }

    public function down(): void
    {
        Schema::table('colonies', function (Blueprint $table) {
            $table->dropColumn(['rera_approved', 'meta_title', 'meta_description']);
        });
    }
};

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
        Schema::table('colonies', function (Blueprint $table) {
            if (!Schema::hasColumn('colonies', 'developer_logo')) {
                $table->string('developer_logo')->nullable()->after('developer_name');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('colonies', function (Blueprint $table) {
            if (Schema::hasColumn('colonies', 'developer_logo')) {
                $table->dropColumn('developer_logo');
            }
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('colonies') && Schema::hasColumn('colonies', 'status')) {
            Schema::table('colonies', function (Blueprint $table) {
                $table->string('status', 30)->default('pending_verification')->change();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('colonies') && Schema::hasColumn('colonies', 'status')) {
            Schema::table('colonies', function (Blueprint $table) {
                $table->string('status', 30)->default('active')->change();
            });
        }
    }
};

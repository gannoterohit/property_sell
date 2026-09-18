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
        Schema::table('colony_enquiries', function (Blueprint $table) {
            $table->foreignId('broker_id')->nullable()->after('colony_id')->constrained('users')->nullOnDelete();
            $table->index(['broker_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('colony_enquiries', function (Blueprint $table) {
            $table->dropConstrainedForeignId('broker_id');
        });
    }
};

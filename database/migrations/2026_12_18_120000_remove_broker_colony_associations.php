<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('colony_enquiries') && Schema::hasColumn('colony_enquiries', 'broker_id')) {
            Schema::table('colony_enquiries', function (Blueprint $table) {
                $table->dropConstrainedForeignId('broker_id');
            });
        }

        Schema::dropIfExists('colony_brokers');
    }

    public function down(): void
    {
        if (Schema::hasTable('colony_enquiries') && !Schema::hasColumn('colony_enquiries', 'broker_id')) {
            Schema::table('colony_enquiries', function (Blueprint $table) {
                $table->foreignId('broker_id')->nullable()->after('colony_id')->constrained('users')->nullOnDelete();
                $table->index(['broker_id', 'created_at']);
            });
        }

        if (!Schema::hasTable('colony_brokers')) {
            Schema::create('colony_brokers', function (Blueprint $table) {
                $table->id();
                $table->foreignId('colony_id')->constrained('colonies')->cascadeOnDelete();
                $table->foreignId('broker_id')->constrained('users')->cascadeOnDelete();
                $table->string('status', 30)->default('active');
                $table->string('designation', 100)->default('Authorized Channel Partner');
                $table->string('commission_note', 255)->nullable();
                $table->timestamps();
                $table->unique(['colony_id', 'broker_id']);
                $table->index(['broker_id', 'status']);
                $table->index(['colony_id', 'status']);
            });
        }
    }
};

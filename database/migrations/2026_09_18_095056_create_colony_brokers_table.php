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
        Schema::create('colony_brokers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('colony_id')->constrained('colonies')->cascadeOnDelete();
            $table->foreignId('broker_id')->constrained('users')->cascadeOnDelete();
            $table->string('status', 30)->default('active'); // active, pending, inactive
            $table->string('designation', 100)->default('Authorized Channel Partner'); // Authorized Channel Partner, Exclusive Partner, Preferred Associate
            $table->string('commission_note', 255)->nullable();
            $table->timestamps();

            $table->unique(['colony_id', 'broker_id']);
            $table->index(['broker_id', 'status']);
            $table->index(['colony_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('colony_brokers');
    }
};

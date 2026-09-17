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
        Schema::create('broker_requirements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('purpose', ['rent', 'buy'])->default('rent');
            $table->string('property_type', 100)->default('2bhk');
            $table->string('city', 100);
            $table->string('locality', 255);
            $table->unsignedBigInteger('budget_min')->nullable();
            $table->unsignedBigInteger('budget_max');
            $table->string('tenant_type', 100)->nullable(); // e.g. Family, Bachelors, Company Lease, Any
            $table->enum('possession_timeline', ['immediate', 'within_15_days', 'within_month', 'flexible'])->default('immediate');
            $table->string('commission_split', 50)->default('50_50'); // 50_50, standard, negotiable
            $table->text('description')->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('whatsapp', 30)->nullable();
            $table->enum('status', ['open', 'fulfilled', 'closed'])->default('open');
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'city', 'purpose'], 'idx_broker_req_status_city_purpose');
            $table->index('user_id', 'idx_broker_req_user');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('broker_requirements');
    }
};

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
        Schema::create('colonies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('tagline')->nullable();
            $table->string('project_type', 50)->default('plotted_development'); // plotted_development, built_houses, multistorey_apartments, mixed_township
            $table->string('city', 100);
            $table->string('locality', 150);
            $table->text('address')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('total_area', 100)->nullable(); // e.g. "45 Bigha", "20 Acres"
            $table->unsignedInteger('total_units')->nullable(); // e.g. 210 plots/houses
            $table->decimal('price_starting_from', 15, 2)->nullable();
            $table->decimal('price_max', 15, 2)->nullable();
            $table->decimal('rate_per_sqft', 10, 2)->nullable();
            $table->string('possession_status', 50)->default('ready_to_move'); // ready_to_move, under_construction, immediate_registry
            $table->string('possession_date', 100)->nullable();
            $table->string('rera_number', 100)->nullable();
            $table->boolean('tncp_approved')->default(false);
            $table->boolean('bank_approved')->default(false);
            $table->text('approved_banks')->nullable();
            $table->string('cover_image')->nullable();
            $table->string('master_layout_image')->nullable(); // site plan naksha
            $table->json('gallery_images')->nullable(); // sample house / campus gallery
            $table->json('floor_plan_images')->nullable(); // 2D/3D house floor plans
            $table->string('video_url')->nullable(); // walkthrough drone video
            $table->string('brochure_file')->nullable(); // pdf brochure path
            $table->json('amenities')->nullable(); // colony features
            $table->json('unit_configurations')->nullable(); // plot sizes or house types
            $table->json('specifications')->nullable(); // construction specs
            $table->string('developer_name', 150)->nullable();
            $table->string('developer_phone', 30)->nullable();
            $table->string('developer_whatsapp', 30)->nullable();
            $table->string('developer_email', 150)->nullable();
            $table->longText('description')->nullable();
            $table->string('status', 30)->default('active'); // active, pending, sold_out
            $table->boolean('is_featured')->default(false);
            $table->unsignedInteger('views_count')->default(0);
            $table->timestamps();

            $table->index(['city', 'status']);
            $table->index('is_featured');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('colonies');
    }
};

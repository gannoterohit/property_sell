<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('colonies', function (Blueprint $table) {
            $table->string('locality', 150)->nullable()->change();
            if (!Schema::hasColumn('colonies', 'price_prefix')) {
                $table->string('price_prefix', 50)->nullable()->after('price_max');
            }
            if (!Schema::hasColumn('colonies', 'contact_person')) {
                $table->string('contact_person', 100)->nullable()->after('developer_email');
            }
            if (!Schema::hasColumn('colonies', 'road_width_ft')) {
                $table->unsignedInteger('road_width_ft')->nullable()->after('total_units');
            }
            if (!Schema::hasColumn('colonies', 'plot_min_size')) {
                $table->decimal('plot_min_size', 10, 2)->nullable()->after('road_width_ft');
            }
            if (!Schema::hasColumn('colonies', 'plot_max_size')) {
                $table->decimal('plot_max_size', 10, 2)->nullable()->after('plot_min_size');
            }
            if (!Schema::hasColumn('colonies', 'available_units')) {
                $table->unsignedInteger('available_units')->nullable()->after('total_units');
            }
            if (!Schema::hasColumn('colonies', 'google_map_embed_url')) {
                $table->text('google_map_embed_url')->nullable()->after('longitude');
            }
            if (!Schema::hasColumn('colonies', 'state')) {
                $table->string('state', 100)->nullable()->after('city');
            }
            if (!Schema::hasColumn('colonies', 'landmark')) {
                $table->string('landmark', 190)->nullable()->after('address');
            }
            if (!Schema::hasColumn('colonies', 'leads_count')) {
                $table->unsignedInteger('leads_count')->default(0)->after('views_count');
            }
            if (!Schema::hasColumn('colonies', 'highlights')) {
                $table->json('highlights')->nullable()->after('amenities');
            }
            if (!Schema::hasColumn('colonies', 'rera_approved')) {
                $table->boolean('rera_approved')->default(false)->after('rera_number');
            }
            if (!Schema::hasColumn('colonies', 'meta_title')) {
                $table->string('meta_title', 255)->nullable()->after('leads_count');
            }
            if (!Schema::hasColumn('colonies', 'meta_description')) {
                $table->string('meta_description', 300)->nullable()->after('meta_title');
            }
        });
    }

    public function down(): void
    {
        Schema::table('colonies', function (Blueprint $table) {
            // Reversible
        });
    }
};

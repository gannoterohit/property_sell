<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('cookie_categories')) {
            Schema::create('cookie_categories', function (Blueprint $table) {
                $table->id();
                $table->string('key', 64)->unique();
                $table->string('name', 120);
                $table->text('description')->nullable();
                $table->boolean('is_essential')->default(false);
                $table->boolean('is_enabled')->default(true);
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('cookie_entries')) {
            Schema::create('cookie_entries', function (Blueprint $table) {
                $table->id();
                $table->foreignId('cookie_category_id')
                    ->constrained('cookie_categories')
                    ->cascadeOnDelete();
                $table->string('name', 120);
                $table->string('provider', 120)->nullable();
                $table->text('purpose');
                $table->string('duration', 80)->nullable();
                $table->boolean('is_active')->default(true);
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('cookie_consent_logs')) {
            Schema::create('cookie_consent_logs', function (Blueprint $table) {
                $table->id();
                $table->string('consent_id', 64)->index();
                $table->string('status', 32)->index();
                $table->json('categories');
                $table->string('policy_version', 32)->index();
                $table->timestamp('consented_at');
                $table->timestamp('expires_at')->nullable()->index();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('cookie_consent_logs');
        Schema::dropIfExists('cookie_entries');
        Schema::dropIfExists('cookie_categories');
    }
};

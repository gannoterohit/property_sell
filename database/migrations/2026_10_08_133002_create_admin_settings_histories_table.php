<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('admin_settings_histories')) {
            Schema::create('admin_settings_histories', function (Blueprint $table) {
                $table->id();
                $table->string('setting_key')->index();
                $table->longText('old_value')->nullable();
                $table->longText('new_value')->nullable();
                $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->ipAddress('ip_address')->nullable();
                $table->string('user_agent', 500)->nullable();
                $table->text('reason')->nullable();
                $table->timestamps();

                $table->index(['setting_key', 'created_at']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_settings_histories');
    }
};

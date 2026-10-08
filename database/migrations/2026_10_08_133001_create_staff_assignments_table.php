<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('staff_assignments')) {
            Schema::create('staff_assignments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('scope_type'); // city, colony, property, broker, team
                $table->string('scope_value'); // e.g., 'Indore' or ID of colony/property/broker
                $table->string('scope_label')->nullable();
                $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();

                $table->index(['user_id', 'scope_type']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('staff_assignments');
    }
};

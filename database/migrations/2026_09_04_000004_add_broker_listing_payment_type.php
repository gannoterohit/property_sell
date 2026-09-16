<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE payments MODIFY type ENUM('listing','broker_listing','subscription','booking','unlock','featured') NOT NULL DEFAULT 'booking'");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE payments MODIFY type ENUM('listing','subscription','booking','unlock','featured') NOT NULL DEFAULT 'booking'");
        }
    }
};
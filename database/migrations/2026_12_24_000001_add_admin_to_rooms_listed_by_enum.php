<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('rooms') || !Schema::hasColumn('rooms', 'listed_by')) {
            return;
        }

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `rooms` MODIFY COLUMN `listed_by` ENUM('owner', 'broker', 'admin') NOT NULL DEFAULT 'owner'");
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('rooms') || !Schema::hasColumn('rooms', 'listed_by')) {
            return;
        }

        if (DB::getDriverName() === 'mysql') {
            DB::table('rooms')->where('listed_by', 'admin')->update(['listed_by' => 'owner']);
            DB::statement("ALTER TABLE `rooms` MODIFY COLUMN `listed_by` ENUM('owner', 'broker') NOT NULL DEFAULT 'owner'");
        }
    }
};

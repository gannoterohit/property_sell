<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private function indexExists(string $table, string $indexName): bool
    {
        if (DB::getDriverName() !== 'mysql') {
            return false;
        }

        $rows = DB::select(
            "SELECT 1 FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND INDEX_NAME = ? LIMIT 1",
            [$table, $indexName]
        );

        return !empty($rows);
    }

    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        $redundant = [
            'rooms' => ['idx_rooms_city_status'],
            'enquiries' => ['enquiries_user_room_idx', 'idx_enquiries_user_room'],
            'payments' => ['idx_payments_user_status'],
        ];

        foreach ($redundant as $table => $indexes) {
            if (!Schema::hasTable($table)) {
                continue;
            }
            foreach ($indexes as $index) {
                if ($this->indexExists($table, $index)) {
                    DB::statement("ALTER TABLE `{$table}` DROP INDEX `{$index}`");
                }
            }
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        $restore = [
            ['rooms', 'idx_rooms_city_status', '(`city`, `status`, `listing_status`)'],
            ['enquiries', 'enquiries_user_room_idx', '(`user_id`, `room_id`)'],
            ['enquiries', 'idx_enquiries_user_room', '(`user_id`, `room_id`)'],
            ['payments', 'idx_payments_user_status', '(`user_id`, `status`)'],
        ];

        foreach ($restore as [$table, $index, $cols]) {
            if (Schema::hasTable($table) && !$this->indexExists($table, $index)) {
                DB::statement("ALTER TABLE `{$table}` ADD INDEX `{$index}` {$cols}");
            }
        }
    }
};

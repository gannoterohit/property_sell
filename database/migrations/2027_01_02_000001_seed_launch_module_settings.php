<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('settings')) {
            return;
        }

        $rows = [
            ['key' => 'module_rent_enabled', 'value' => '1', 'type' => 'boolean', 'group' => 'business', 'description' => 'Enable Rent Module'],
            ['key' => 'module_sell_enabled', 'value' => '1', 'type' => 'boolean', 'group' => 'business', 'description' => 'Enable Sell Module'],
            ['key' => 'module_colonies_enabled', 'value' => '1', 'type' => 'boolean', 'group' => 'business', 'description' => 'Enable Colonies Module'],
            ['key' => 'colony_owner_module_enabled', 'value' => '1', 'type' => 'boolean', 'group' => 'business', 'description' => 'Enable Colony Owner Module'],
            ['key' => 'owner_module_enabled', 'value' => '1', 'type' => 'boolean', 'group' => 'business', 'description' => 'Enable Owner Module'],
            ['key' => 'user_panel_enabled', 'value' => '1', 'type' => 'boolean', 'group' => 'business', 'description' => 'Enable User Panel'],
        ];

        foreach ($rows as $row) {
            DB::table('settings')->insertOrIgnore($row);
        }

        if (Schema::hasTable('broker_settings')) {
            DB::table('broker_settings')->insertOrIgnore([
                'key' => 'broker_module_enabled',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'broker',
                'description' => 'Enable/disable entire broker module',
            ]);
        }
    }

    public function down(): void
    {
        // Preserve existing administrator choices on rollback.
    }
};

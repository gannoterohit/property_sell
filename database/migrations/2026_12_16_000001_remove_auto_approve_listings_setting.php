<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('settings')) {
            DB::table('settings')->where('key', 'auto_approve_listings')->delete();
        }

        Cache::forget('settings.all');
    }

    public function down(): void
    {
        if (Schema::hasTable('settings')) {
            DB::table('settings')->insertOrIgnore([
                'key' => 'auto_approve_listings',
                'value' => '0',
                'type' => 'boolean',
                'group' => 'general',
                'description' => 'Legacy listing auto-approval setting',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        Cache::forget('settings.all');
    }
};

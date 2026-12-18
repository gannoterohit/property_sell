<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Preserve colonies already marked active and verified before the separate
     * verification_status field was introduced (whose default is pending).
     */
    public function up(): void
    {
        if (!Schema::hasTable('colonies')
            || !Schema::hasColumn('colonies', 'verification_status')
            || !Schema::hasColumn('colonies', 'is_verified')) {
            return;
        }

        DB::table('colonies')
            ->where('status', 'active')
            ->where('is_verified', true)
            ->where('verification_status', 'pending')
            ->update(['verification_status' => 'verified']);
    }

    public function down(): void
    {
        // Intentionally do not downgrade verification state. Doing so would
        // hide previously approved colonies again and could undo later reviews.
    }
};

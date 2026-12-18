<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('rooms') || !Schema::hasColumn('rooms', 'colony_id')) {
            return;
        }

        $brokerListings = DB::table('rooms')->whereNotNull('colony_id');

        if (Schema::hasColumn('rooms', 'broker_id')) {
            $brokerListings->where(function ($query) {
                $query->whereNotNull('broker_id');

                if (Schema::hasColumn('rooms', 'listing_type')) {
                    $query->orWhere('listing_type', 'broker');
                }

                if (Schema::hasColumn('rooms', 'user_id') && Schema::hasTable('users')) {
                    $query->orWhereIn('user_id', DB::table('users')->select('id')->where('role', 'broker'));
                }
            });
        } elseif (Schema::hasColumn('rooms', 'listing_type')) {
            $brokerListings->where('listing_type', 'broker');
        } else {
            return;
        }

        $brokerListings->update(['colony_id' => null]);
    }

    public function down(): void
    {
        // Broker listing associations are intentionally not restored.
    }
};

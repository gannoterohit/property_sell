<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('colony_enquiries', function (Blueprint $table) {
            if (!Schema::hasColumn('colony_enquiries', 'status')) {
                $table->string('status', 30)->default('new')->after('message'); // new, contacted, site_visit_scheduled, converted, lost
            }
            if (!Schema::hasColumn('colony_enquiries', 'source')) {
                $table->string('source', 50)->nullable()->after('status');
            }
            if (!Schema::hasColumn('colony_enquiries', 'notes')) {
                $table->text('notes')->nullable()->after('source');
            }
            if (!Schema::hasColumn('colony_enquiries', 'user_agent')) {
                $table->text('user_agent')->nullable()->after('ip_address');
            }
        });
    }

    public function down(): void
    {
        Schema::table('colony_enquiries', function (Blueprint $table) {
            $table->dropColumn(['status', 'source', 'notes', 'user_agent']);
        });
    }
};

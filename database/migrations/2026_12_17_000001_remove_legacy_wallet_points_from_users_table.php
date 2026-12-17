<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('users', 'wallet')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('wallet');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('users', 'wallet')) {
            Schema::table('users', function (Blueprint $table) {
                $table->decimal('wallet', 10, 2)->default(0)->after('role');
            });
        }
    }
};

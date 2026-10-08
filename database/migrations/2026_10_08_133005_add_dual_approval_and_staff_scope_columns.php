<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // 1. Add verification and dual approval columns to rooms
        Schema::table('rooms', function (Blueprint $table) {
            if (!Schema::hasColumn('rooms', 'verified_by')) {
                $table->foreignId('verified_by')->nullable()->after('listing_status')->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('rooms', 'verified_at')) {
                $table->timestamp('verified_at')->nullable()->after('verified_by');
            }
            if (!Schema::hasColumn('rooms', 'approved_by')) {
                $table->foreignId('approved_by')->nullable()->after('verified_at')->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('rooms', 'approved_at')) {
                $table->timestamp('approved_at')->nullable()->after('approved_by');
            }
            if (!Schema::hasColumn('rooms', 'published_at')) {
                $table->timestamp('published_at')->nullable()->after('approved_at');
            }
        });

        // 2. Add verification and approval workflow columns to colonies
        Schema::table('colonies', function (Blueprint $table) {
            if (!Schema::hasColumn('colonies', 'verification_status')) {
                $table->string('verification_status')->default('pending')->after('is_verified')->index();
            }
            if (!Schema::hasColumn('colonies', 'verified_by')) {
                $table->foreignId('verified_by')->nullable()->after('verification_status')->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('colonies', 'verified_at')) {
                $table->timestamp('verified_at')->nullable()->after('verified_by');
            }
            if (!Schema::hasColumn('colonies', 'approved_by')) {
                $table->foreignId('approved_by')->nullable()->after('verified_at')->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('colonies', 'approved_at')) {
                $table->timestamp('approved_at')->nullable()->after('approved_by');
            }
        });

        // 3. Add staff team and force logout to users
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'team')) {
                $table->string('team')->nullable()->after('admin_role_id');
            }
            if (!Schema::hasColumn('users', 'force_logout_at')) {
                $table->timestamp('force_logout_at')->nullable()->after('last_admin_login_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['team', 'force_logout_at']);
        });

        Schema::table('colonies', function (Blueprint $table) {
            $table->dropForeign(['verified_by']);
            $table->dropForeign(['approved_by']);
            $table->dropColumn(['verification_status', 'verified_by', 'verified_at', 'approved_by', 'approved_at']);
        });

        Schema::table('rooms', function (Blueprint $table) {
            $table->dropForeign(['verified_by']);
            $table->dropForeign(['approved_by']);
            $table->dropColumn(['verified_by', 'verified_at', 'approved_by', 'approved_at', 'published_at']);
        });
    }
};

<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ColonyMigrationsTest extends TestCase
{
    private string $previousConnection;

    protected function setUp(): void
    {
        parent::setUp();

        $this->previousConnection = DB::getDefaultConnection();
        config(['database.connections.colony_migration_test' => [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
            'foreign_key_constraints' => true,
        ]]);
        DB::purge('colony_migration_test');
        DB::setDefaultConnection('colony_migration_test');

        Schema::create('colonies', function ($table): void {
            $table->id();
            $table->string('status');
            $table->boolean('is_verified');
            $table->string('verification_status')->default('pending');
        });
    }

    protected function tearDown(): void
    {
        DB::purge('colony_migration_test');
        DB::setDefaultConnection($this->previousConnection);
        parent::tearDown();
    }

    public function test_rejection_reason_migration_adds_nullable_column_and_rollback_removes_it(): void
    {
        $migration = require base_path('database/migrations/2026_12_18_130000_add_rejection_reason_to_colonies_table.php');

        $migration->up();
        $this->assertTrue(Schema::hasColumn('colonies', 'rejection_reason'));

        $migration->down();
        $this->assertFalse(Schema::hasColumn('colonies', 'rejection_reason'));
    }

    public function test_legacy_verification_backfill_only_promotes_active_verified_pending_rows(): void
    {
        DB::table('colonies')->insert([
            ['id' => 1, 'status' => 'active', 'is_verified' => true, 'verification_status' => 'pending'],
            ['id' => 2, 'status' => 'inactive', 'is_verified' => true, 'verification_status' => 'pending'],
            ['id' => 3, 'status' => 'active', 'is_verified' => false, 'verification_status' => 'pending'],
            ['id' => 4, 'status' => 'active', 'is_verified' => true, 'verification_status' => 'verified'],
            ['id' => 5, 'status' => 'active', 'is_verified' => true, 'verification_status' => 'rejected'],
        ]);

        $migration = require base_path('database/migrations/2026_12_18_131000_backfill_legacy_approved_colony_verification.php');
        $migration->up();

        $this->assertSame('verified', DB::table('colonies')->where('id', 1)->value('verification_status'));
        $this->assertSame('pending', DB::table('colonies')->where('id', 2)->value('verification_status'));
        $this->assertSame('pending', DB::table('colonies')->where('id', 3)->value('verification_status'));
        $this->assertSame('verified', DB::table('colonies')->where('id', 4)->value('verification_status'));
        $this->assertSame('rejected', DB::table('colonies')->where('id', 5)->value('verification_status'));

        // The migration intentionally has no data rollback: reverting would
        // make a formerly visible approved colony private again.
        $migration->down();
        $this->assertSame('verified', DB::table('colonies')->where('id', 1)->value('verification_status'));
    }
}

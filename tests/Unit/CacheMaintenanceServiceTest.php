<?php

namespace Tests\Unit;

use App\Services\CacheMaintenanceService;
use Illuminate\Support\Facades\Artisan;
use RuntimeException;
use Tests\TestCase;

class CacheMaintenanceServiceTest extends TestCase
{
    public function test_cache_clear_command_failure_is_reported(): void
    {
        Artisan::shouldReceive('call')
            ->once()
            ->with('cache:clear')
            ->andReturn(1);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('cache:clear');

        app(CacheMaintenanceService::class)->clearAllApplicationCaches();
    }
}

<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ColonyOwnerSeparationTest extends TestCase
{
    public function test_colony_owner_web_module_has_its_own_protected_routes(): void
    {
        foreach ([
            'colony-owner.dashboard',
            'colony-owner.profile',
            'colony-owner.colonies.index',
            'colony-owner.colonies.create',
            'colony-owner.colonies.store',
            'colony-owner.colonies.edit',
            'colony-owner.colonies.update',
            'colony-owner.colonies.destroy',
            'colony-owner.colonies.leads',
        ] as $name) {
            $route = Route::getRoutes()->getByName($name);
            $this->assertNotNull($route, "Missing Colony Owner route {$name}");
            $this->assertContains('auth', $route->gatherMiddleware());
            $this->assertContains('role:colony_owner', $route->gatherMiddleware());
        }
    }

    public function test_broker_colony_management_routes_are_removed(): void
    {
        foreach (['agent.colonies.index', 'agent.colonies.store', 'agent.colonies.update', 'agent.colonies.destroy'] as $name) {
            $this->assertNull(Route::getRoutes()->getByName($name));
        }
    }

    public function test_colony_owner_api_routes_require_sanctum_and_colony_owner_role(): void
    {
        $route = Route::getRoutes()->getByAction('App\\Http\\Controllers\\Api\\ApiColonyOwnerController@store');

        $this->assertNotNull($route);
        $this->assertContains('auth:sanctum', $route->gatherMiddleware());
        $this->assertContains('role:colony_owner', $route->gatherMiddleware());
    }

    public function test_broker_colony_api_routes_are_removed(): void
    {
        $brokerColonyRoutes = collect(Route::getRoutes())
            ->filter(fn ($route) => str_starts_with($route->uri(), 'api/v1/broker/colonies'));

        $this->assertCount(0, $brokerColonyRoutes);
    }

    public function test_broker_colony_association_schema_is_removed(): void
    {
        $this->assertFalse(Schema::hasTable('colony_brokers'));
        $this->assertFalse(Schema::hasColumn('colony_enquiries', 'broker_id'));
    }
}

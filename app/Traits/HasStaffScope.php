<?php

namespace App\Traits;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

trait HasStaffScope
{
    /**
     * Scope a query to only include records accessible to the given staff user.
     */
    public function scopeForStaff(Builder $query, ?User $staff = null): Builder
    {
        $staff = $staff ?: auth()->user();
        if (!$staff || $staff->role !== 'admin' || $staff->isSuperAdmin()) {
            return $query;
        }

        $assignedCities = $staff->assignedCities();
        $assignedColonies = $staff->assignedColonyIds();
        $assignedBrokers = $staff->assignedBrokerIds();

        // 1. Location-based scoping (city)
        if (!empty($assignedCities)) {
            $query->whereIn('city', $assignedCities);
        }

        // 2. Colony-based scoping
        if (!empty($assignedColonies)) {
            if ($this->getTable() === 'colonies') {
                $query->whereIn('id', $assignedColonies);
            } elseif (\Illuminate\Support\Facades\Schema::hasColumn($this->getTable(), 'colony_id')) {
                $query->whereIn('colony_id', $assignedColonies);
            }
        }

        // 3. Broker-based scoping
        if (!empty($assignedBrokers)) {
            if ($this->getTable() === 'users') {
                $query->whereIn('id', $assignedBrokers);
            } elseif (\Illuminate\Support\Facades\Schema::hasColumn($this->getTable(), 'broker_id')) {
                $query->whereIn('broker_id', $assignedBrokers);
            }
        }

        return $query;
    }
}

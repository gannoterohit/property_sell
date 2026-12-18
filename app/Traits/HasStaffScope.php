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
        $table = $this->getTable();
        $hasScopeConstraint = false;

        // 1. Location-based scoping (city)
        if (!empty($assignedCities) && \Illuminate\Support\Facades\Schema::hasColumn($table, 'city')) {
            $query->whereIn('city', $assignedCities);
            $hasScopeConstraint = true;
        }

        // 2. Colony-based scoping
        if (!empty($assignedColonies)) {
            if ($table === 'colonies') {
                $query->whereIn('id', $assignedColonies);
                $hasScopeConstraint = true;
            } elseif (\Illuminate\Support\Facades\Schema::hasColumn($table, 'colony_id')) {
                $query->whereIn('colony_id', $assignedColonies);
                $hasScopeConstraint = true;
            }
        }

        // 3. Broker-based scoping
        if (!empty($assignedBrokers)) {
            if ($table === 'users') {
                $query->whereIn('id', $assignedBrokers);
                $hasScopeConstraint = true;
            } elseif (\Illuminate\Support\Facades\Schema::hasColumn($table, 'broker_id')) {
                $query->whereIn('broker_id', $assignedBrokers);
                $hasScopeConstraint = true;
            }
        }

        // A restricted staff account with no assignment applicable to this
        // model must see no rows. Never interpret an empty scope as global.
        if (!$hasScopeConstraint) {
            $query->whereRaw('1 = 0');
        }

        return $query;
    }
}

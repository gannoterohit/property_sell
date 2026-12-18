<?php

namespace App\Services;

use App\Models\AdminActivityLog;
use App\Models\Colony;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class ColonyOwnerActivityLogger
{
    public function record(Request $request, string $action, Colony $colony): void
    {
        if (!Schema::hasTable('admin_activity_logs')) {
            return;
        }

        AdminActivityLog::create([
            'actor_id' => Auth::id(),
            'action' => 'colony_owner.' . $action,
            'description' => ucfirst(str_replace('_', ' ', $action)) . ' colony: ' . $colony->name,
            'route_name' => $request->route()?->getName(),
            'method' => $request->method(),
            'subject_type' => Colony::class,
            'subject_id' => $colony->id,
            'ip_address' => $request->ip(),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 500),
            'metadata' => ['colony_owner_id' => Auth::id()],
        ]);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Colony;
use App\Models\User;
use Illuminate\Http\Request;

class ColonyOwnerController extends Controller
{
    public function index(Request $request)
    {
        $visibleColonies = Colony::query()->forStaff();
        $visibleOwnerIds = (clone $visibleColonies)
            ->whereNotNull('user_id')
            ->select('user_id')
            ->distinct();

        $ownersQuery = User::where('role', 'colony_owner')
            ->when(!auth()->user()?->isSuperAdmin(), fn ($query) => $query->whereIn('id', $visibleOwnerIds))
            ->withCount(['colonies' => fn ($query) => $query->forStaff()]);

        $owners = $ownersQuery
            ->when($request->filled('search'), function ($query) use ($request) {
                $term = trim((string) $request->input('search'));
                $query->where(function ($sub) use ($term) {
                    $sub->where('name', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%")
                        ->orWhere('phone', 'like', "%{$term}%");
                });
            })
            ->when($request->input('status') === 'active', fn ($query) => $query->where('is_blocked', false))
            ->when($request->input('status') === 'blocked', fn ($query) => $query->where('is_blocked', true))
            ->latest()->paginate(20)->withQueryString();

        return view('admin.colony-owners.index', compact('owners'));
    }

    public function show(User $user)
    {
        abort_unless($user->role === 'colony_owner', 404);
        $coloniesQuery = Colony::query()->forStaff()->where('user_id', $user->id);
        $admin = auth()->user();
        // Super Admin can inspect an owner account before their first colony
        // is created. Restricted staff must have at least one colony in scope.
        abort_unless($admin?->isSuperAdmin() || (clone $coloniesQuery)->exists(), 404);
        $colonies = $coloniesQuery->withCount('enquiries')->latest()->paginate(15);

        return view('admin.colony-owners.show', compact('user', 'colonies'));
    }

    public function toggle(Request $request, User $user)
    {
        abort_unless($user->role === 'colony_owner', 404);
        $this->authorizeOwnerScope($user);
        $request->validate(['block_reason' => 'nullable|string|max:255']);
        $blocking = !$user->is_blocked;
        $user->update([
            'is_blocked' => $blocking,
            'block_reason' => $blocking ? ($request->input('block_reason') ?: 'Deactivated by administrator') : null,
        ]);

        return back()->with('success', $blocking ? 'Colony Owner account deactivated.' : 'Colony Owner account activated.');
    }

    private function authorizeOwnerScope(User $user): void
    {
        $admin = auth()->user();
        if ($admin?->isSuperAdmin()) {
            return;
        }

        abort_unless(
            Colony::query()->forStaff($admin)->where('user_id', $user->id)->exists(),
            404
        );
    }
}

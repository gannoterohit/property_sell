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
        $owners = User::where('role', 'colony_owner')
            ->withCount('colonies')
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
        $colonies = Colony::where('user_id', $user->id)->withCount('enquiries')->latest()->paginate(15);

        return view('admin.colony-owners.show', compact('user', 'colonies'));
    }

    public function toggle(Request $request, User $user)
    {
        abort_unless($user->role === 'colony_owner', 404);
        $request->validate(['block_reason' => 'nullable|string|max:255']);
        $blocking = !$user->is_blocked;
        $user->update([
            'is_blocked' => $blocking,
            'block_reason' => $blocking ? ($request->input('block_reason') ?: 'Deactivated by administrator') : null,
        ]);

        return back()->with('success', $blocking ? 'Colony Owner account deactivated.' : 'Colony Owner account activated.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Colony;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ColonyOwnerController extends Controller
{
    public function create(Request $request)
    {
        abort_unless(\App\Models\Setting::isColoniesEnabled() && \App\Models\Setting::isColonyOwnerModuleEnabled(), 503);
        abort_unless(
            $request->user()->isSuperAdmin()
                || $request->user()->hasAdminPermission('colonies.create')
                || $request->user()->hasAdminPermission('colonies.edit'),
            403
        );

        return view('admin.members.form', ['member' => new User, 'memberRole' => 'colony_owner']);
    }

    public function store(Request $request)
    {
        abort_unless(\App\Models\Setting::isColoniesEnabled() && \App\Models\Setting::isColonyOwnerModuleEnabled(), 503);
        abort_unless(
            $request->user()->isSuperAdmin()
                || $request->user()->hasAdminPermission('colonies.create')
                || $request->user()->hasAdminPermission('colonies.edit'),
            403
        );

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'phone' => ['nullable', 'string', 'max:20', Rule::unique('users', 'phone')],
            'verification_status' => ['required', Rule::in(['pending', 'under_review', 'verified', 'rejected'])],
            'referral_code' => ['nullable', 'string', 'max:20'],
            'wallet_balance' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'free_unlocks' => ['required', 'integer', 'min:0', 'max:100000'],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
            'block_reason' => ['nullable', 'string', 'max:255'],
            'is_blocked' => ['nullable', 'boolean'],
            'email_verified' => ['nullable', 'boolean'],
        ]);

        $verified = $data['verification_status'] === 'verified';
        $referredBy = null;
        if ($request->filled('referral_code') && \App\Models\Setting::isEnabled('referral_enabled', true)) {
            $referredBy = User::where('referral_code', trim((string) $request->input('referral_code')))->value('id');
        }
        unset($data['email_verified'], $data['referral_code']);
        $owner = User::create([
            ...$data,
            'password' => Hash::make(Str::random(64)),
            'role' => 'colony_owner',
            'referred_by_id' => $referredBy,
            'is_verified' => $verified,
            'verified_at' => $verified ? now() : null,
            'email_verified_at' => $request->boolean('email_verified') ? now() : null,
            'is_blocked' => $request->boolean('is_blocked'),
            'block_reason' => $request->boolean('is_blocked') ? ($request->input('block_reason') ?: 'Blocked by administrator') : null,
        ]);

        return redirect()->route('admin.colony-owners.show', $owner)
            ->with('success', 'Colony Owner account created successfully.');
    }
    public function index(Request $request)
    {
        $visibleColonies = Colony::query()->forStaff();
        $visibleOwnerIds = (clone $visibleColonies)
            ->whereNotNull('user_id')
            ->select('user_id')
            ->distinct();

        $ownersQuery = User::withTrashed()->where('role', 'colony_owner')
            ->when(!auth()->user()?->isSuperAdmin(), fn ($query) => $query->whereIn('id', $visibleOwnerIds))
            ->withCount(['colonies' => fn ($query) => $query->forStaff()]);

        $sort = $request->input('sort', 'latest');
        $ownersQuery = match ($sort) {
            'oldest' => $ownersQuery->oldest(),
            'name' => $ownersQuery->orderBy('name'),
            'colonies_count' => $ownersQuery->orderByDesc('colonies_count'),
            default => $ownersQuery->latest(),
        };

        $owners = $ownersQuery
            ->when($request->filled('search'), function ($query) use ($request) {
                $term = trim((string) $request->input('search'));
                $query->where(function ($sub) use ($term) {
                    $sub->where('name', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%")
                        ->orWhere('phone', 'like', "%{$term}%");
                });
            })
            ->when($request->input('status') === 'active', fn ($query) => $query->whereNull('deleted_at')->where('is_blocked', false))
            ->when($request->input('status') === 'blocked', fn ($query) => $query->whereNull('deleted_at')->where('is_blocked', true))
            ->when($request->input('status') === 'deleted', fn ($query) => $query->whereNotNull('deleted_at'))
            ->paginate(20)->withQueryString();

        $statsQuery = User::withTrashed()->where('role', 'colony_owner');
        if (!auth()->user()?->isSuperAdmin()) {
            $statsQuery->whereIn('id', $visibleOwnerIds);
        }

        $scopedColonies = fn () => Colony::query()->forStaff();
        $scopedColonyIds = fn () => Colony::query()->forStaff()->select('colonies.id');

        $stats = [
            'total' => (clone $statsQuery)->whereNull('deleted_at')->count(),
            'active' => (clone $statsQuery)->whereNull('deleted_at')->where('is_blocked', false)->count(),
            'blocked' => (clone $statsQuery)->whereNull('deleted_at')->where('is_blocked', true)->count(),
            'deleted' => (clone $statsQuery)->whereNotNull('deleted_at')->count(),
            'colonies_total' => $scopedColonies()->count(),
            'colonies_pending' => $scopedColonies()->where('status', 'pending_verification')->count(),
            'colonies_approved' => $scopedColonies()->where('status', 'active')->where('is_verified', true)->where('verification_status', 'verified')->count(),
            'colonies_rejected' => $scopedColonies()->where('status', 'rejected')->count(),
            'enquiries_total' => \App\Models\ColonyEnquiry::whereIn('colony_id', $scopedColonyIds())->count(),
        ];

        return view('admin.colony-owners.index', compact('owners', 'stats'));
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

    public function edit(Request $request, User $user)
    {
        abort_unless(\App\Models\Setting::isColoniesEnabled(), 503);
        abort_unless($user->role === 'colony_owner', 404);
        $this->authorizeOwnerScope($user);

        return view('admin.members.form', ['member' => $user, 'memberRole' => 'colony_owner']);
    }

    public function update(Request $request, User $user)
    {
        abort_unless(\App\Models\Setting::isColoniesEnabled(), 503);
        abort_unless($user->role === 'colony_owner', 404);
        $this->authorizeOwnerScope($user);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:20', Rule::unique('users', 'phone')->ignore($user->id)],
            'verification_status' => ['required', Rule::in(['pending', 'under_review', 'verified', 'rejected'])],
            'wallet_balance' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'free_unlocks' => ['required', 'integer', 'min:0', 'max:100000'],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
            'block_reason' => ['nullable', 'string', 'max:255'],
            'is_blocked' => ['nullable', 'boolean'],
            'email_verified' => ['nullable', 'boolean'],
        ]);

        $verified = $data['verification_status'] === 'verified';
        $isBlocked = $request->boolean('is_blocked');
        unset($data['email_verified']);

        $user->update([
            ...$data,
            'is_verified' => $verified,
            'verified_at' => $verified ? ($user->verified_at ?? now()) : null,
            'email_verified_at' => $request->boolean('email_verified') ? ($user->email_verified_at ?? now()) : null,
            'is_blocked' => $isBlocked,
            'block_reason' => $isBlocked ? ($request->input('block_reason') ?: 'Blocked by administrator') : null,
        ]);

        return redirect()->route('admin.colony-owners.show', $user)
            ->with('success', 'Colony Owner account updated successfully.');
    }

    public function destroy(User $user)
    {
        abort_unless($user->role === 'colony_owner', 404);
        $this->authorizeOwnerScope($user);

        $name = $user->name;
        $user->delete();

        return redirect()->route('admin.colony-owners.index')
            ->with('success', "Colony Owner '{$name}' deleted successfully.");
    }

    public function toggle(Request $request, User $user)
    {
        abort_unless($user->role === 'colony_owner', 404);
        $this->authorizeOwnerScope($user);
        $request->validate(['block_reason' => 'nullable|string|max:255']);
        $blocking = !$user->is_blocked;
        $reason = $blocking ? ($request->input('block_reason') ?: 'Deactivated by administrator') : null;
        $user->update([
            'is_blocked' => $blocking,
            'block_reason' => $reason,
        ]);

        try {
            \App\Services\NotificationService::notifyColonyOwnerAccountStatus($user, $blocking, $reason);
        } catch (\Throwable $e) {
            report($e);
        }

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

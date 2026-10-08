<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminLoginHistory;
use App\Models\User;
use Illuminate\Http\Request;

class AdminSecurityController extends Controller
{
    public function index(Request $request)
    {
        $loginsQuery = AdminLoginHistory::with('user')->latest();

        if ($request->filled('status')) {
            $loginsQuery->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $loginsQuery->where(function ($q) use ($request) {
                $q->where('email', 'like', '%'.$request->search.'%')
                  ->orWhere('ip_address', 'like', '%'.$request->search.'%');
            });
        }

        $logins = $loginsQuery->paginate(20)->withQueryString();

        $stats = [
            'total_attempts' => AdminLoginHistory::count(),
            'successful_logins' => AdminLoginHistory::where('status', 'success')->count(),
            'failed_logins' => AdminLoginHistory::where('status', 'failed')->count(),
            'blocked_logins' => AdminLoginHistory::where('status', 'blocked')->count(),
            'active_staff_count' => User::where('role', 'admin')->where('is_staff_active', true)->count(),
        ];

        $staffMembers = User::where('role', 'admin')->with('adminRole')->latest('last_admin_login_at')->get();

        return view('admin.security.index', compact('logins', 'stats', 'staffMembers'));
    }

    public function forceLogout(User $user)
    {
        abort_unless($user->role === 'admin', 404);
        abort_if(auth()->id() === $user->id, 422, 'You cannot terminate your own active session.');

        $user->update(['force_logout_at' => now()]);

        return back()->with('success', "Active sessions for {$user->name} have been revoked. They will be forced to log in again.");
    }
}

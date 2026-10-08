<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminSettingHistory;
use App\Models\User;
use Illuminate\Http\Request;

class AdminSettingHistoryController extends Controller
{
    public function index(Request $request)
    {
        $query = AdminSettingHistory::with('changer')->latest();

        if ($request->filled('key')) {
            $query->where('setting_key', 'like', '%'.$request->key.'%');
        }

        if ($request->filled('changed_by')) {
            $query->where('changed_by', $request->changed_by);
        }

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        $histories = $query->paginate(25)->withQueryString();
        $staffMembers = User::where('role', 'admin')->orderBy('name')->get();

        return view('admin.settings.history', compact('histories', 'staffMembers'));
    }
}

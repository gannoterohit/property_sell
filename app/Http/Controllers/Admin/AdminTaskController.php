<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminTask;
use App\Models\User;
use Illuminate\Http\Request;

class AdminTaskController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = AdminTask::with(['assigner', 'assignee'])->latest();

        // If not super admin, show tasks assigned to this staff or created by this staff
        if (!$user->isSuperAdmin()) {
            $query->where(function ($q) use ($user) {
                $q->where('assigned_to', $user->id)
                  ->orWhere('assigned_by', $user->id);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('assigned_to')) {
            $query->where('assigned_to', $request->assigned_to);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%'.$request->search.'%')
                  ->orWhere('description', 'like', '%'.$request->search.'%');
            });
        }

        $tasks = $query->paginate(15)->withQueryString();
        $staffMembers = User::where('role', 'admin')->where('is_staff_active', true)->orderBy('name')->get();

        $stats = [
            'total' => AdminTask::count(),
            'pending' => AdminTask::where('status', 'pending')->count(),
            'in_progress' => AdminTask::where('status', 'in_progress')->count(),
            'completed' => AdminTask::where('status', 'completed')->count(),
            'urgent' => AdminTask::where('priority', 'urgent')->whereIn('status', ['pending', 'in_progress'])->count(),
        ];

        return view('admin.tasks.index', compact('tasks', 'staffMembers', 'stats'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:200',
            'description' => 'nullable|string|max:2000',
            'task_type' => 'required|string|in:verify_property,verify_colony,verify_broker,support_followup,general',
            'assigned_to' => 'required|exists:users,id',
            'priority' => 'required|in:low,medium,high,urgent',
            'due_at' => 'nullable|date',
            'subject_type' => 'nullable|string',
            'subject_id' => 'nullable|integer',
        ]);

        $data['assigned_by'] = auth()->id();
        $data['status'] = 'pending';

        $task = AdminTask::create($data);

        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('admin_notifications') && (int) $data['assigned_to'] !== (int) auth()->id()) {
                \App\Models\AdminNotification::create([
                    'type' => 'task_assigned',
                    'title' => 'New Task Assigned: ' . $task->title,
                    'message' => 'Priority: ' . strtoupper($task->priority) . ($task->due_at ? ' • Due: ' . $task->due_at->format('d M Y') : ''),
                    'link' => route('admin.tasks.index'),
                    'icon' => 'fa-list-check',
                    'is_read' => false,
                ]);
            }
        } catch (\Throwable $e) {
            // Never block task creation if notification logging fails
        }

        return back()->with('success', 'Operational task assigned successfully.');
    }

    public function update(Request $request, AdminTask $task)
    {
        $user = auth()->user();
        if (!$user->isSuperAdmin() && $task->assigned_to !== $user->id && $task->assigned_by !== $user->id) {
            abort(403, 'You are not authorized to update this task.');
        }

        $data = $request->validate([
            'status' => 'required|in:pending,in_progress,completed,rejected',
            'notes' => 'nullable|string|max:2000',
            'title' => 'sometimes|required|string|max:200',
            'description' => 'sometimes|nullable|string|max:2000',
            'task_type' => 'sometimes|required|string|in:verify_property,verify_colony,verify_broker,support_followup,general',
            'assigned_to' => 'sometimes|required|exists:users,id',
            'priority' => 'sometimes|required|in:low,medium,high,urgent',
            'due_at' => 'sometimes|nullable|date',
        ]);

        if ($data['status'] === 'completed' && $task->status !== 'completed') {
            $data['completed_at'] = now();
        } elseif ($data['status'] !== 'completed') {
            $data['completed_at'] = null;
        }

        $task->update($data);

        return back()->with('success', 'Task updated successfully.');
    }

    public function destroy(AdminTask $task)
    {
        $user = auth()->user();
        if (!$user->isSuperAdmin() && $task->assigned_by !== $user->id) {
            abort(403, 'Only the task creator or Super Admin can delete this task.');
        }

        $task->delete();

        return back()->with('success', 'Task removed successfully.');
    }
}

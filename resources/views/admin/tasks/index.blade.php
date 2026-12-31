@extends('layouts.admin')
@section('title', 'Tasks & Assignments')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-misc.css') }}">
@endpush

@section('admin-content')
<div class="space-y-6 p-5 lg:p-7" x-data="{ showCreateModal: false, showEditModal: false, editTask: {} }">
    {{-- Header --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest admin-theme-text">Internal Workflow Management</p>
            <h1 class="mt-1 text-2xl font-extrabold text-slate-950">Tasks & Staff Assignments</h1>
            <p class="mt-1 text-sm text-slate-500">Super Admin can delegate verification, moderation, and follow-up tasks to staff members with priorities & deadlines.</p>
        </div>
        <div>
            <button @click="showCreateModal = true" type="button" class="inline-flex items-center gap-2 rounded-xl admin-theme-bg px-4 py-2.5 text-xs font-bold text-white shadow-sm hover:opacity-95 transition">
                <i class="fas fa-plus"></i> Assign New Task
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-bold text-emerald-800 flex items-center gap-2">
            <i class="fas fa-circle-check text-emerald-600"></i>{{ session('success') }}
        </div>
    @endif

    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-3.5">
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Total Tasks</span>
            <p class="mt-2 text-2xl font-black text-slate-900">{{ $stats['total'] }}</p>
        </div>
        <div class="rounded-2xl border border-amber-100 bg-amber-50/40 p-4 shadow-sm">
            <span class="text-[10px] font-extrabold uppercase tracking-wider text-amber-700">Pending Review</span>
            <p class="mt-2 text-2xl font-black text-amber-950">{{ $stats['pending'] }}</p>
        </div>
        <div class="rounded-2xl border border-indigo-100 bg-indigo-50/40 p-4 shadow-sm">
            <span class="text-[10px] font-extrabold uppercase tracking-wider text-indigo-700">In Progress</span>
            <p class="mt-2 text-2xl font-black text-indigo-950">{{ $stats['in_progress'] }}</p>
        </div>
        <div class="rounded-2xl border border-emerald-100 bg-emerald-50/40 p-4 shadow-sm">
            <span class="text-[10px] font-extrabold uppercase tracking-wider text-emerald-700">Completed</span>
            <p class="mt-2 text-2xl font-black text-emerald-950">{{ $stats['completed'] }}</p>
        </div>
        <div class="rounded-2xl border border-red-100 bg-red-50/40 p-4 shadow-sm col-span-2 lg:col-span-1">
            <span class="text-[10px] font-extrabold uppercase tracking-wider text-red-700">Urgent SLA</span>
            <p class="mt-2 text-2xl font-black text-red-950">{{ $stats['urgent'] }}</p>
        </div>
    </div>

    {{-- Tasks List --}}
    <section class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
        <div class="border-b border-slate-100 bg-slate-50/80 px-5 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex items-center gap-2 overflow-x-auto">
                <a href="{{ route('admin.tasks.index') }}" class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ !request('status') ? 'admin-theme-bg text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200' }}">All</a>
                <a href="{{ route('admin.tasks.index', ['status' => 'pending']) }}" class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ request('status') === 'pending' ? 'bg-amber-500 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200' }}">Pending</a>
                <a href="{{ route('admin.tasks.index', ['status' => 'in_progress']) }}" class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ request('status') === 'in_progress' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200' }}">In Progress</a>
                <a href="{{ route('admin.tasks.index', ['status' => 'completed']) }}" class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ request('status') === 'completed' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200' }}">Completed</a>
            </div>

            <form method="GET" action="{{ route('admin.tasks.index') }}" class="flex items-center gap-2">
                <select name="priority" onchange="this.form.submit()" class="rounded-xl border-slate-200 bg-white text-xs font-semibold px-3 py-1.5 text-slate-700">
                    <option value="">All Priorities</option>
                    <option value="urgent" @selected(request('priority') === 'urgent')>Urgent</option>
                    <option value="high" @selected(request('priority') === 'high')>High</option>
                    <option value="medium" @selected(request('priority') === 'medium')>Medium</option>
                    <option value="low" @selected(request('priority') === 'low')>Low</option>
                </select>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search task..." class="rounded-xl border-slate-200 bg-white text-xs px-3 py-1.5 text-slate-700">
                <button type="submit" class="admin-theme-bg text-white px-3 py-1.5 rounded-xl text-xs font-bold shadow-sm"><i class="fas fa-search"></i></button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs min-w-[980px]">
                <thead class="bg-slate-50 text-[10px] font-extrabold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                    <tr>
                        <th class="px-5 py-3">Task / Description</th>
                        <th class="px-4 py-3">Category</th>
                        <th class="px-4 py-3">Assigned To</th>
                        <th class="px-4 py-3">Priority</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Due Date</th>
                        <th class="px-5 py-3 text-right">Quick Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($tasks as $t)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="px-5 py-3.5 max-w-sm">
                                <p class="font-bold text-slate-900 text-xs">{{ $t->title }}</p>
                                @if($t->description)
                                    <p class="text-[11px] text-slate-500 line-clamp-1 mt-0.5">{{ $t->description }}</p>
                                @endif
                                <span class="text-[10px] text-slate-400 mt-1 block">Created by {{ $t->assigner?->name ?? 'Super Admin' }} • {{ $t->created_at->diffForHumans() }}</span>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-700 uppercase tracking-wider">
                                    {{ str_replace('_', ' ', $t->task_type) }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="font-bold text-slate-800">{{ $t->assignee?->name ?? 'Unassigned' }}</span>
                                <span class="block text-[10px] text-slate-400">{{ $t->assignee?->adminRole?->name ?? 'Staff' }}</span>
                            </td>
                            <td class="px-4 py-3.5">
                                @php
                                    $pBadge = match($t->priority) {
                                        'urgent' => 'bg-red-100 text-red-800 border-red-200',
                                        'high' => 'bg-orange-100 text-orange-800 border-orange-200',
                                        'medium' => 'bg-blue-100 text-blue-800 border-blue-200',
                                        default => 'bg-slate-100 text-slate-700 border-slate-200',
                                    };
                                @endphp
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase border {{ $pBadge }}">
                                    {{ $t->priority }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5">
                                @php
                                    $sBadge = match($t->status) {
                                        'completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        'in_progress' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                        'rejected' => 'bg-red-50 text-red-700 border-red-200',
                                        default => 'bg-amber-50 text-amber-700 border-amber-200',
                                    };
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[10px] font-extrabold border {{ $sBadge }}">
                                    {{ ucfirst(str_replace('_', ' ', $t->status)) }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-slate-600 font-semibold whitespace-nowrap">
                                @if($t->due_at)
                                    <span class="{{ $t->due_at->isPast() && $t->status !== 'completed' ? 'text-red-600 font-bold' : '' }}">
                                        {{ $t->due_at->format('d M Y') }}
                                    </span>
                                @else
                                    <span class="text-slate-400">No deadline</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <form action="{{ route('admin.tasks.update', $t) }}" method="POST" class="inline-flex items-center gap-1.5">
                                    @csrf
                                    @method('PUT')
                                    <select name="status" onchange="this.form.submit()" class="rounded-lg border-slate-200 text-[11px] font-bold py-1 px-2 text-slate-700">
                                        <option value="pending" @selected($t->status === 'pending')>Pending</option>
                                        <option value="in_progress" @selected($t->status === 'in_progress')>In Progress</option>
                                        <option value="completed" @selected($t->status === 'completed')>Completed</option>
                                        <option value="rejected" @selected($t->status === 'rejected')>Rejected</option>
                                    </select>
                                </form>
                                @php
                                    $editTaskPayload = [
                                        'url' => route('admin.tasks.update', $t),
                                        'title' => $t->title,
                                        'description' => $t->description,
                                        'task_type' => $t->task_type,
                                        'assigned_to' => $t->assigned_to,
                                        'priority' => $t->priority,
                                        'status' => $t->status,
                                        'due_at' => optional($t->due_at)->format('Y-m-d'),
                                        'notes' => $t->notes,
                                    ];
                                @endphp
                                <button type="button"
                                        @click='editTask = @json($editTaskPayload); showEditModal = true'
                                        class="p-1.5 text-slate-400 hover:text-slate-900 transition" title="Edit task / Notes">
                                    <i class="fas fa-pen text-xs"></i>
                                </button>
                                @if(auth()->user()->isSuperAdmin() || $t->assigned_by === auth()->id())
                                    <form action="{{ route('admin.tasks.destroy', $t) }}" method="POST" class="inline admin-confirm" data-confirm-title="Delete this task?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-slate-400 hover:text-red-600 transition" title="Delete"><i class="fas fa-trash text-xs"></i></button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-slate-400">
                                <i class="fas fa-clipboard-check text-3xl mb-2 text-slate-300 block"></i>
                                No internal tasks found in this queue.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($tasks->hasPages())
            <div class="px-5 py-3 border-t border-slate-100 bg-slate-50/50">
                {{ $tasks->links() }}
            </div>
        @endif
    </section>

    {{-- Create Task Modal --}}
    <div x-show="showCreateModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
        <div @click.away="showCreateModal = false" class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl border border-slate-200">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4 mb-4">
                <h3 class="text-base font-extrabold text-slate-900">Assign Operational Task</h3>
                <button @click="showCreateModal = false" type="button" class="text-slate-400 hover:text-slate-600"><i class="fas fa-xmark"></i></button>
            </div>

            <form action="{{ route('admin.tasks.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Task Title *</label>
                    <input type="text" name="title" required placeholder="e.g. Verify RERA & legal docs for Colony XYZ" class="w-full rounded-xl border-slate-200 text-xs px-3 py-2.5">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Task Category *</label>
                        <select name="task_type" required class="w-full rounded-xl border-slate-200 text-xs px-3 py-2.5">
                            <option value="verify_property">Verify Property</option>
                            <option value="verify_colony">Verify Colony</option>
                            <option value="verify_broker">Verify Broker</option>
                            <option value="support_followup">Support Follow-up</option>
                            <option value="general">General Task</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Assign To Staff *</label>
                        <select name="assigned_to" required class="w-full rounded-xl border-slate-200 text-xs px-3 py-2.5">
                            @foreach($staffMembers as $sm)
                                <option value="{{ $sm->id }}">{{ $sm->name }} ({{ $sm->adminRole?->name ?? 'Admin' }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Priority *</label>
                        <select name="priority" required class="w-full rounded-xl border-slate-200 text-xs px-3 py-2.5">
                            <option value="medium">Medium Priority</option>
                            <option value="high">High Priority</option>
                            <option value="urgent">Urgent Priority</option>
                            <option value="low">Low Priority</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Due Date</label>
                        <input type="date" name="due_at" class="w-full rounded-xl border-slate-200 text-xs px-3 py-2">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Instructions / Description</label>
                    <textarea name="description" rows="3" placeholder="Provide context, required checks or checklist..." class="w-full rounded-xl border-slate-200 text-xs px-3 py-2"></textarea>
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                    <button @click="showCreateModal = false" type="button" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50">Cancel</button>
                    <button type="submit" class="admin-theme-bg px-5 py-2 rounded-xl text-xs font-bold text-white shadow-sm">Assign Task</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Edit Task & Notes Modal --}}
    <div x-show="showEditModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
        <div @click.away="showEditModal = false" class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl border border-slate-200">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4 mb-4">
                <h3 class="text-base font-extrabold text-slate-900">Edit Task &amp; Notes</h3>
                <button @click="showEditModal = false" type="button" class="text-slate-400 hover:text-slate-600"><i class="fas fa-xmark"></i></button>
            </div>

            <form :action="editTask.url" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Task Title *</label>
                    <input type="text" name="title" x-model="editTask.title" required class="w-full rounded-xl border-slate-200 text-xs px-3 py-2.5">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Status *</label>
                        <select name="status" x-model="editTask.status" required class="w-full rounded-xl border-slate-200 text-xs px-3 py-2.5">
                            <option value="pending">Pending</option>
                            <option value="in_progress">In Progress</option>
                            <option value="completed">Completed</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Priority *</label>
                        <select name="priority" x-model="editTask.priority" required class="w-full rounded-xl border-slate-200 text-xs px-3 py-2.5">
                            <option value="low">Low Priority</option>
                            <option value="medium">Medium Priority</option>
                            <option value="high">High Priority</option>
                            <option value="urgent">Urgent Priority</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Assigned To *</label>
                        <select name="assigned_to" x-model="editTask.assigned_to" required class="w-full rounded-xl border-slate-200 text-xs px-3 py-2.5">
                            @foreach($staffMembers as $sm)
                                <option value="{{ $sm->id }}">{{ $sm->name }} ({{ $sm->adminRole?->name ?? 'Admin' }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Due Date</label>
                        <input type="date" name="due_at" x-model="editTask.due_at" class="w-full rounded-xl border-slate-200 text-xs px-3 py-2">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Instructions / Description</label>
                    <textarea name="description" x-model="editTask.description" rows="2" class="w-full rounded-xl border-slate-200 text-xs px-3 py-2"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Follow-up Notes</label>
                    <textarea name="notes" x-model="editTask.notes" rows="2" placeholder="Add verification remarks or follow-up outcome..." class="w-full rounded-xl border-slate-200 text-xs px-3 py-2"></textarea>
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                    <button @click="showEditModal = false" type="button" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50">Cancel</button>
                    <button type="submit" class="admin-theme-bg px-5 py-2 rounded-xl text-xs font-bold text-white shadow-sm">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

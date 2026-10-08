@extends('layouts.admin')
@section('title', 'Security Center')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-misc.css') }}">
@endpush

@section('admin-content')
<div class="space-y-6 p-5 lg:p-7">
    {{-- Header --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest admin-theme-text">Platform Security & Audit</p>
            <h1 class="mt-1 text-2xl font-extrabold text-slate-950">Security Center</h1>
            <p class="mt-1 text-sm text-slate-500">Monitor active administrator sessions, login attempts, failed credentials, and revoke employee access.</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-50 text-emerald-700 text-xs font-bold border border-emerald-200">
                <i class="fas fa-shield-halved"></i> Active Protection Live
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-bold text-emerald-800 flex items-center gap-2">
            <i class="fas fa-circle-check text-emerald-600"></i>{{ session('success') }}
        </div>
    @endif

    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Total Attempts</span>
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600"><i class="fas fa-fingerprint text-xs"></i></span>
            </div>
            <p class="mt-2 text-2xl font-black text-slate-900">{{ number_format($stats['total_attempts']) }}</p>
            <p class="mt-1 text-[11px] text-slate-500 font-medium">Logged authentication requests</p>
        </div>

        <div class="rounded-2xl border border-emerald-100 bg-emerald-50/40 p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-extrabold uppercase tracking-wider text-emerald-700">Successful Logins</span>
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700"><i class="fas fa-circle-check text-xs"></i></span>
            </div>
            <p class="mt-2 text-2xl font-black text-emerald-950">{{ number_format($stats['successful_logins']) }}</p>
            <p class="mt-1 text-[11px] text-emerald-700 font-medium">Verified admin entries</p>
        </div>

        <div class="rounded-2xl border border-red-100 bg-red-50/40 p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-extrabold uppercase tracking-wider text-red-700">Failed Attempts</span>
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-red-100 text-red-700"><i class="fas fa-triangle-exclamation text-xs"></i></span>
            </div>
            <p class="mt-2 text-2xl font-black text-red-950">{{ number_format($stats['failed_logins']) }}</p>
            <p class="mt-1 text-[11px] text-red-700 font-medium">Blocked invalid passwords</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Active Staff</span>
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-slate-100 text-slate-600"><i class="fas fa-user-shield text-xs"></i></span>
            </div>
            <p class="mt-2 text-2xl font-black text-slate-900">{{ number_format($stats['active_staff_count']) }}</p>
            <p class="mt-1 text-[11px] text-slate-500 font-medium">Authorized administrator accounts</p>
        </div>
    </div>

    {{-- Active Staff Sessions & Force Logout --}}
    <section class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
        <div class="border-b border-slate-100 bg-slate-50/80 px-5 py-4 flex items-center justify-between">
            <div>
                <h2 class="text-sm font-extrabold text-slate-900">Administrator Accounts & Active Access</h2>
                <p class="text-xs text-slate-500">Super Admin can instantly terminate sessions to protect compromised staff accounts.</p>
            </div>
            <span class="text-xs font-bold text-slate-400 bg-white px-2.5 py-1 rounded-lg border border-slate-200 shadow-2xs">
                {{ $staffMembers->count() }} Employees
            </span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs min-w-[900px]">
                <thead class="bg-slate-50 text-[10px] font-extrabold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                    <tr>
                        <th class="px-5 py-3">Staff Member</th>
                        <th class="px-4 py-3">Role Profile</th>
                        <th class="px-4 py-3">Team</th>
                        <th class="px-4 py-3">Last Active</th>
                        <th class="px-4 py-3">Session Revocation</th>
                        <th class="px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($staffMembers as $staff)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-50 text-indigo-700 font-extrabold text-xs">
                                        {{ strtoupper(substr($staff->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-900">{{ $staff->name }}</p>
                                        <p class="text-[11px] text-slate-400">{{ $staff->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[10px] font-extrabold {{ $staff->isSuperAdmin() ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-700' }}">
                                    {{ $staff->adminRole?->name ?? 'Super Admin' }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-slate-600 font-medium">
                                {{ $staff->team ?: 'General Operations' }}
                            </td>
                            <td class="px-4 py-3.5 text-slate-500 font-semibold">
                                {{ $staff->last_admin_login_at ? $staff->last_admin_login_at->diffForHumans() : 'Never' }}
                            </td>
                            <td class="px-4 py-3.5">
                                @if($staff->force_logout_at)
                                    <span class="inline-flex items-center gap-1 text-[10px] font-bold text-red-600 bg-red-50 px-2 py-0.5 rounded-md">
                                        <i class="fas fa-ban"></i> Terminated ({{ $staff->force_logout_at->diffForHumans() }})
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md">
                                        <i class="fas fa-check"></i> Standard
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                @if(auth()->id() !== $staff->id && auth()->user()->isSuperAdmin())
                                    <form action="{{ route('admin.security.forceLogout', $staff) }}" method="POST" class="inline admin-confirm" data-confirm-title="Revoke session for {{ $staff->name }}?" data-confirm-text="This employee will immediately be kicked out and forced to log in again.">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-red-200 bg-red-50 text-red-700 hover:bg-red-100 font-bold text-[11px] transition shadow-2xs">
                                            <i class="fas fa-right-from-bracket"></i> Force Logout
                                        </button>
                                    </form>
                                @else
                                    <span class="text-[11px] text-slate-400 font-medium">Self / Active</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    {{-- Login Attempts Audit Trail --}}
    <section class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
        <div class="border-b border-slate-100 bg-slate-50/80 px-5 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-sm font-extrabold text-slate-900">Authentication & Login History Audit</h2>
                <p class="text-xs text-slate-500">Complete immutable record of all access requests, IP addresses, and user agents.</p>
            </div>
            <form method="GET" action="{{ route('admin.security.index') }}" class="flex items-center gap-2">
                <select name="status" onchange="this.form.submit()" class="rounded-xl border-slate-200 bg-white text-xs font-semibold px-3 py-2 text-slate-700">
                    <option value="">All Statuses</option>
                    <option value="success" @selected(request('status') === 'success')>Success</option>
                    <option value="failed" @selected(request('status') === 'failed')>Failed</option>
                    <option value="blocked" @selected(request('status') === 'blocked')>Blocked</option>
                </select>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search email or IP..." class="rounded-xl border-slate-200 bg-white text-xs px-3 py-2 text-slate-700 placeholder:text-slate-400">
                <button type="submit" class="admin-theme-bg text-white px-3 py-2 rounded-xl text-xs font-bold shadow-sm"><i class="fas fa-search"></i></button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs min-w-[960px]">
                <thead class="bg-slate-50 text-[10px] font-extrabold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                    <tr>
                        <th class="px-5 py-3">Timestamp</th>
                        <th class="px-4 py-3">Account Email</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">IP Address</th>
                        <th class="px-4 py-3">Failure Reason / Notes</th>
                        <th class="px-5 py-3">Device / User Agent</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($logins as $log)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="px-5 py-3 text-slate-600 font-semibold whitespace-nowrap">
                                {{ $log->created_at->format('d M Y, h:i A') }}
                                <span class="block text-[10px] text-slate-400 font-normal">{{ $log->created_at->diffForHumans() }}</span>
                            </td>
                            <td class="px-4 py-3 font-bold text-slate-900">
                                {{ $log->email }}
                                @if($log->user)
                                    <span class="block text-[10px] text-slate-400 font-medium">{{ $log->user->name }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if($log->status === 'success')
                                    <span class="inline-flex items-center gap-1 text-[10px] font-extrabold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-lg border border-emerald-200">
                                        <i class="fas fa-check-circle"></i> Success
                                    </span>
                                @elseif($log->status === 'failed')
                                    <span class="inline-flex items-center gap-1 text-[10px] font-extrabold text-red-700 bg-red-50 px-2.5 py-1 rounded-lg border border-red-200">
                                        <i class="fas fa-circle-xmark"></i> Failed
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 text-[10px] font-extrabold text-amber-700 bg-amber-50 px-2.5 py-1 rounded-lg border border-amber-200">
                                        <i class="fas fa-ban"></i> Blocked
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 font-mono text-[11px] text-slate-700">
                                {{ $log->ip_address ?: 'Unknown IP' }}
                            </td>
                            <td class="px-4 py-3 text-slate-500 font-medium">
                                {{ $log->failure_reason ?: 'Valid authentication' }}
                            </td>
                            <td class="px-5 py-3 text-slate-400 max-w-xs truncate text-[11px]" title="{{ $log->user_agent }}">
                                {{ $log->user_agent ?: 'Unknown Browser' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-slate-400">
                                <i class="fas fa-shield-cat text-3xl mb-2 text-slate-300 block"></i>
                                No login history records found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($logins->hasPages())
            <div class="px-5 py-3 border-t border-slate-100 bg-slate-50/50">
                {{ $logins->links() }}
            </div>
        @endif
    </section>
</div>
@endsection

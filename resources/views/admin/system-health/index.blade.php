@extends('layouts.admin')
@section('title', 'System Health')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-misc.css') }}">
@endpush

@section('admin-content')
<div class="space-y-6 p-5 lg:p-7">
    {{-- Header --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest admin-theme-text">Diagnostics & Observability</p>
            <h1 class="mt-1 text-2xl font-extrabold text-slate-950">System Health</h1>
            <p class="mt-1 text-sm text-slate-500">Real-time status diagnostics for database, storage, caching, mailers, and payment gateways.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.system-health.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50 shadow-2xs transition">
                <i class="fas fa-arrows-rotate text-indigo-500"></i> Refresh Health Checks
            </a>
            <form method="POST" action="{{ route('admin.system-health.clear-cache') }}" onsubmit="return confirm('Clear application, view, route and config caches?');">
                @csrf
                <button type="submit" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl border border-amber-200 bg-amber-50 text-xs font-bold text-amber-800 hover:bg-amber-100 shadow-2xs transition">
                    <i class="fas fa-broom"></i> Clear Cache
                </button>
            </form>
        </div>
    </div>

    {{-- System Core Components Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        {{-- Database Health --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm space-y-3">
            <div class="flex items-center justify-between">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600"><i class="fas fa-database text-sm"></i></span>
                @if($health['database']['status'] === 'operational')
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-800"><i class="fas fa-circle text-[6px]"></i> Operational</span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-red-100 text-red-800"><i class="fas fa-circle text-[6px]"></i> Critical</span>
                @endif
            </div>
            <div>
                <h3 class="font-extrabold text-slate-900 text-base">MySQL Database</h3>
                <p class="text-xs text-slate-500 mt-0.5">{{ $health['database']['details'] }}</p>
            </div>
            <div class="border-t border-slate-100 pt-3 grid grid-cols-2 gap-2 text-xs">
                <div>
                    <span class="text-[10px] font-bold text-slate-400 block uppercase">Latency</span>
                    <strong class="text-slate-800">{{ $health['database']['latency'] }}</strong>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-slate-400 block uppercase">Engine Version</span>
                    <strong class="text-slate-800 truncate block">{{ $health['database']['version'] }}</strong>
                </div>
            </div>
        </div>

        {{-- Cache Health --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm space-y-3">
            <div class="flex items-center justify-between">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600"><i class="fas fa-bolt text-sm"></i></span>
                @if($health['cache']['status'] === 'operational')
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-800"><i class="fas fa-circle text-[6px]"></i> Operational</span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-red-100 text-red-800"><i class="fas fa-circle text-[6px]"></i> Error</span>
                @endif
            </div>
            <div>
                <h3 class="font-extrabold text-slate-900 text-base">Caching Engine</h3>
                <p class="text-xs text-slate-500 mt-0.5">{{ $health['cache']['details'] }}</p>
            </div>
            <div class="border-t border-slate-100 pt-3 text-xs">
                <span class="text-[10px] font-bold text-slate-400 block uppercase">Cache Store</span>
                <strong class="text-slate-800 uppercase">{{ $health['cache']['driver'] }}</strong>
            </div>
        </div>

        {{-- Storage Disk --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm space-y-3">
            <div class="flex items-center justify-between">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-purple-50 text-purple-600"><i class="fas fa-hard-drive text-sm"></i></span>
                @if($health['storage']['status'] === 'operational')
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-800"><i class="fas fa-circle text-[6px]"></i> Writable</span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-red-100 text-red-800"><i class="fas fa-circle text-[6px]"></i> Read-Only</span>
                @endif
            </div>
            <div>
                <h3 class="font-extrabold text-slate-900 text-base">Storage & Media Disk</h3>
                <p class="text-xs text-slate-500 mt-0.5">{{ $health['storage']['details'] }}</p>
            </div>
            <div class="border-t border-slate-100 pt-3 text-xs">
                <span class="text-[10px] font-bold text-slate-400 block uppercase">Filesystem Disk</span>
                <strong class="text-slate-800">{{ $health['storage']['disk'] }} (Storage symlink active)</strong>
            </div>
        </div>

        {{-- Payment Gateway --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm space-y-3">
            <div class="flex items-center justify-between">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600"><i class="fas fa-credit-card text-sm"></i></span>
                @if($health['payments']['status'] === 'operational')
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-800"><i class="fas fa-circle text-[6px]"></i> Ready</span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-amber-100 text-amber-800"><i class="fas fa-circle text-[6px]"></i> Key Missing</span>
                @endif
            </div>
            <div>
                <h3 class="font-extrabold text-slate-900 text-base">Razorpay Gateway</h3>
                <p class="text-xs text-slate-500 mt-0.5">{{ $health['payments']['details'] }}</p>
            </div>
            <div class="border-t border-slate-100 pt-3 text-xs">
                <a href="{{ route('admin.settings') }}#payment" class="text-indigo-600 hover:text-indigo-800 font-bold inline-flex items-center gap-1">Configure credentials <i class="fas fa-arrow-right text-[10px]"></i></a>
            </div>
        </div>

        {{-- Mail SMTP --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm space-y-3">
            <div class="flex items-center justify-between">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600"><i class="fas fa-envelope text-sm"></i></span>
                @if($health['mail']['status'] === 'operational')
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-800"><i class="fas fa-circle text-[6px]"></i> Configured</span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-amber-100 text-amber-800"><i class="fas fa-circle text-[6px]"></i> Incomplete</span>
                @endif
            </div>
            <div>
                <h3 class="font-extrabold text-slate-900 text-base">Mail Notifications (SMTP)</h3>
                <p class="text-xs text-slate-500 mt-0.5">{{ $health['mail']['details'] }}</p>
            </div>
            <div class="border-t border-slate-100 pt-3 text-xs">
                <span class="text-[10px] font-bold text-slate-400 block uppercase">Host</span>
                <strong class="text-slate-800 truncate block">{{ $health['mail']['host'] }}</strong>
            </div>
        </div>

        {{-- Queue & Worker Health --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm space-y-3">
            <div class="flex items-center justify-between">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-cyan-50 text-cyan-600"><i class="fas fa-list-check text-sm"></i></span>
                @if($health['queue']['status'] === 'operational')
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-800"><i class="fas fa-circle text-[6px]"></i> Active</span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-amber-100 text-amber-800"><i class="fas fa-circle text-[6px]"></i> Attention</span>
                @endif
            </div>
            <div>
                <h3 class="font-extrabold text-slate-900 text-base">Queue & Background Jobs</h3>
                <p class="text-xs text-slate-500 mt-0.5">{{ $health['queue']['details'] }}</p>
            </div>
            <div class="border-t border-slate-100 pt-3 grid grid-cols-3 gap-2 text-xs">
                <div>
                    <span class="text-[10px] font-bold text-slate-400 block uppercase">Driver</span>
                    <strong class="text-slate-800 uppercase">{{ $health['queue']['driver'] }}</strong>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-slate-400 block uppercase">Pending</span>
                    <strong class="text-slate-800">{{ $health['queue']['pending_jobs'] }}</strong>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-slate-400 block uppercase">Failed</span>
                    <strong class="{{ $health['queue']['failed_jobs'] > 0 ? 'text-red-600 font-bold' : 'text-slate-800' }}">{{ $health['queue']['failed_jobs'] }}</strong>
                </div>
            </div>
        </div>

        {{-- App Environment --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm space-y-3">
            <div class="flex items-center justify-between">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-600"><i class="fas fa-server text-sm"></i></span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-indigo-100 text-indigo-800">
                    {{ strtoupper($health['app']['environment']) }}
                </span>
            </div>
            <div>
                <h3 class="font-extrabold text-slate-900 text-base">Server & Runtime</h3>
                <p class="text-xs text-slate-500 mt-0.5">PHP {{ $health['app']['php_version'] }} • Laravel {{ $health['app']['laravel_version'] }}</p>
            </div>
            <div class="border-t border-slate-100 pt-3 grid grid-cols-2 gap-2 text-xs">
                <div>
                    <span class="text-[10px] font-bold text-slate-400 block uppercase">Debug Mode</span>
                    <strong class="text-slate-800">{{ $health['app']['debug_mode'] }}</strong>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-slate-400 block uppercase">Timezone</span>
                    <strong class="text-slate-800">{{ $health['app']['timezone'] }}</strong>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

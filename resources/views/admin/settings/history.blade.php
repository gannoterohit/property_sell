@extends('layouts.admin')
@section('title', 'Settings Change History')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-misc.css') }}">
@endpush

@section('admin-content')
<div class="space-y-6 p-5 lg:p-7">
    {{-- Header --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest admin-theme-text">Configuration Audit Trail</p>
            <h1 class="mt-1 text-2xl font-extrabold text-slate-950">Settings Change History</h1>
            <p class="mt-1 text-sm text-slate-500">Every change to business settings, pricing, feature toggles, and gateway configurations is tracked here.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.settings') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50 shadow-2xs transition">
                <i class="fas fa-sliders text-indigo-500"></i> Open Business Settings
            </a>
        </div>
    </div>

    {{-- Filter Toolbar --}}
    <section class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
        <form method="GET" action="{{ route('admin.settings.history') }}" class="p-4 bg-slate-50/80 border-b border-slate-100 flex flex-wrap items-center gap-3">
            <div class="flex-1 min-w-[200px]">
                <input type="text" name="key" value="{{ request('key') }}" placeholder="Search setting key (e.g. module_colonies_enabled, listing_fee)..." class="w-full rounded-xl border-slate-200 bg-white text-xs px-3.5 py-2 text-slate-700 placeholder:text-slate-400">
            </div>

            <div>
                <select name="changed_by" class="rounded-xl border-slate-200 bg-white text-xs font-semibold px-3 py-2 text-slate-700">
                    <option value="">All Staff Members</option>
                    @foreach($staffMembers as $sm)
                        <option value="{{ $sm->id }}" @selected(request('changed_by') == $sm->id)>{{ $sm->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-1.5 text-xs text-slate-500">
                <input type="date" name="from" value="{{ request('from') }}" class="rounded-xl border-slate-200 bg-white text-xs px-2.5 py-1.5">
                <span>to</span>
                <input type="date" name="to" value="{{ request('to') }}" class="rounded-xl border-slate-200 bg-white text-xs px-2.5 py-1.5">
            </div>

            <button type="submit" class="admin-theme-bg text-white px-4 py-2 rounded-xl text-xs font-bold shadow-sm">Filter</button>
            @if(request()->anyFilled(['key', 'changed_by', 'from', 'to']))
                <a href="{{ route('admin.settings.history') }}" class="text-xs font-bold text-slate-500 hover:text-slate-800">Clear</a>
            @endif
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs min-w-[960px]">
                <thead class="bg-slate-50 text-[10px] font-extrabold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                    <tr>
                        <th class="px-5 py-3">Timestamp</th>
                        <th class="px-4 py-3">Setting Key</th>
                        <th class="px-4 py-3">Previous Value</th>
                        <th class="px-4 py-3">New Value</th>
                        <th class="px-4 py-3">Changed By</th>
                        <th class="px-4 py-3">Reason / Context</th>
                        <th class="px-5 py-3">IP Address</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($histories as $h)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="px-5 py-3.5 text-slate-600 font-semibold whitespace-nowrap">
                                {{ $h->created_at->format('d M Y, h:i A') }}
                                <span class="block text-[10px] text-slate-400 font-normal">{{ $h->created_at->diffForHumans() }}</span>
                            </td>
                            <td class="px-4 py-3.5 font-mono text-[11px] font-bold text-slate-900">
                                {{ $h->setting_key }}
                            </td>
                            <td class="px-4 py-3.5 max-w-xs">
                                <span class="inline-block px-2 py-0.5 rounded-md bg-red-50 text-red-700 font-mono text-[10px] border border-red-100 truncate max-w-[200px]" title="{{ $h->old_value }}">
                                    {{ $h->old_value !== null ? $h->old_value : '[NULL / Empty]' }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 max-w-xs">
                                <span class="inline-block px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 font-mono text-[10px] border border-emerald-100 truncate max-w-[200px]" title="{{ $h->new_value }}">
                                    {{ $h->new_value !== null ? $h->new_value : '[NULL / Empty]' }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 font-semibold text-slate-800">
                                {{ $h->changer?->name ?? 'System / Seed' }}
                            </td>
                            <td class="px-4 py-3.5 text-slate-500 font-medium">
                                {{ $h->reason ?: 'Admin Panel update' }}
                            </td>
                            <td class="px-5 py-3.5 font-mono text-[11px] text-slate-400">
                                {{ $h->ip_address ?: '127.0.0.1' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-slate-400">
                                <i class="fas fa-clock-rotate-left text-3xl mb-2 text-slate-300 block"></i>
                                No configuration changes recorded yet. Future setting modifications will appear here automatically.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($histories->hasPages())
            <div class="px-5 py-3 border-t border-slate-100 bg-slate-50/50">
                {{ $histories->links() }}
            </div>
        @endif
    </section>
</div>
@endsection

@extends('layouts.colony-owner')

@section('title', 'Colony Buyer Leads - Colony Owner Workspace')

@push('styles')
<style>
    .colony-owner-lead-badge-new { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
    .colony-owner-lead-badge-contacted { background: #e0e7ff; color: #3730a3; border: 1px solid #c7d2fe; }
    .colony-owner-lead-badge-site_visit_scheduled { background: #fae8ff; color: #86198f; border: 1px solid #f5d0fe; }
    .colony-owner-lead-badge-converted { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
    .colony-owner-lead-badge-lost { background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; }
</style>
@endpush

@section('colony-owner-content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">
                <i class="fas fa-user-tag text-indigo-500"></i> Direct Inquiries
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Colony Buyer Leads</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">High-intent buyer inquiries, brochure downloads, and site visit requests from your colony pages.</p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('colony-owner.colonies.leads.export', request()->query()) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-slate-700 shadow-sm transition">
                <i class="fas fa-file-csv text-emerald-600"></i>
                <span>Export CSV</span>
            </a>
            <a href="{{ route('colony-owner.colonies.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-slate-700 shadow-sm transition">
                <i class="fas fa-map-location-dot text-indigo-600"></i>
                <span>My Colonies</span>
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-xs font-bold text-emerald-800">
            <span class="flex h-7 w-7 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600"><i class="fas fa-check"></i></span>
            {{ session('success') }}
        </div>
    @endif

    <!-- Filters & Search -->
    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <form method="GET" action="{{ route('colony-owner.colonies.leads') }}" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search customer name, phone..." class="h-10 w-full rounded-xl border-slate-200 text-xs font-semibold text-slate-700 placeholder:text-slate-400 focus:border-indigo-500 focus:ring-indigo-500">
            </div>

            <div>
                <select name="colony_id" class="h-10 w-full rounded-xl border-slate-200 text-xs font-semibold text-slate-700 focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">All My Colonies</option>
                    @foreach($myColonies as $colony)
                        <option value="{{ $colony->id }}" {{ request('colony_id') == $colony->id ? 'selected' : '' }}>
                            {{ $colony->name }} ({{ $colony->city }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <select name="status" class="h-10 w-full rounded-xl border-slate-200 text-xs font-semibold text-slate-700 focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">All Statuses</option>
                    <option value="new" {{ request('status') == 'new' ? 'selected' : '' }}>New (Uncontacted)</option>
                    <option value="contacted" {{ request('status') == 'contacted' ? 'selected' : '' }}>Contacted</option>
                    <option value="site_visit_scheduled" {{ request('status') == 'site_visit_scheduled' ? 'selected' : '' }}>Site Visit Scheduled</option>
                    <option value="converted" {{ request('status') == 'converted' ? 'selected' : '' }}>Converted (Booked)</option>
                    <option value="lost" {{ request('status') == 'lost' ? 'selected' : '' }}>Lost / Cold</option>
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="inline-flex h-10 flex-1 items-center justify-center gap-1.5 rounded-xl bg-indigo-600 px-4 text-xs font-bold text-white hover:bg-indigo-700 shadow-sm transition">
                    <i class="fas fa-filter"></i> Filter
                </button>
                @if(request()->anyFilled(['search', 'colony_id', 'status']))
                    <a href="{{ route('colony-owner.colonies.leads') }}" class="inline-flex h-10 items-center justify-center rounded-xl border border-slate-200 bg-white px-3 text-xs font-bold text-slate-600 hover:bg-slate-50 transition" title="Reset Filters">
                        <i class="fas fa-rotate-left"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Leads Table / Grid -->
    <div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
        @if($leads->isEmpty())
            <div class="py-16 text-center px-4">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600 text-xl mb-3">
                    <i class="fas fa-inbox"></i>
                </div>
                <h3 class="text-base font-extrabold text-slate-900">No Buyer Leads Found</h3>
                <p class="mt-1 text-xs text-slate-500 max-w-sm mx-auto">
                    When buyers submit brochure requests or inquiry forms on your colony showcase page, their leads will instantly show up here!
                </p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50/90 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                            <th class="px-5 py-3.5">Customer / Contact</th>
                            <th class="px-4 py-3.5">Colony & Unit Interest</th>
                            <th class="px-4 py-3.5">Lead Intent</th>
                            <th class="px-4 py-3.5">Date & Time</th>
                            <th class="px-4 py-3.5">Follow-up Status</th>
                            <th class="px-5 py-3.5 text-right">Action (1-Click)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($leads as $lead)
                            <tr class="hover:bg-slate-50/70 transition">
                                <!-- Customer Contact -->
                                <td class="px-5 py-4">
                                    <div class="font-extrabold text-slate-900 text-sm">
                                        {{ $lead->name }}
                                    </div>
                                    <div class="flex items-center gap-2 mt-0.5 text-xs font-semibold">
                                        <a href="tel:{{ $lead->phone }}" class="text-slate-700 hover:text-indigo-600">
                                            <i class="fas fa-phone text-indigo-500 text-[10px] mr-1"></i>+91 {{ $lead->phone }}
                                        </a>
                                    </div>
                                    @if($lead->email)
                                        <div class="text-[11px] text-slate-400 mt-0.5">
                                            <i class="fas fa-envelope text-[9px] mr-1"></i>{{ $lead->email }}
                                        </div>
                                    @endif
                                </td>

                                <!-- Colony & Unit Interest -->
                                <td class="px-4 py-4">
                                    @if($lead->colony)
                                        <a href="{{ route('colonies.show', $lead->colony->slug) }}" target="_blank" class="font-extrabold text-slate-900 hover:text-indigo-600 transition">
                                            {{ $lead->colony->name }}
                                        </a>
                                        <p class="text-[11px] text-slate-400">{{ $lead->colony->city }}</p>
                                    @else
                                        <span class="text-slate-400 italic">Project removed</span>
                                    @endif

                                    @if($lead->preferred_unit)
                                        <div class="mt-1.5 inline-flex items-center gap-1 rounded-lg bg-slate-100 px-2 py-0.5 text-[10px] font-bold text-slate-700">
                                            <i class="fas fa-layer-group text-[9px] text-indigo-500"></i> {{ $lead->preferred_unit }}
                                        </div>
                                    @endif
                                </td>

                                <!-- Intent & Message -->
                                <td class="px-4 py-4 max-w-xs">
                                    <span class="inline-flex rounded-md px-2 py-0.5 text-[10px] font-extrabold uppercase {{ $lead->intent === 'brochure' ? 'bg-emerald-50 text-emerald-800' : 'bg-purple-50 text-purple-800' }}">
                                        {{ str_replace('_', ' ', $lead->intent) }}
                                    </span>
                                    @if($lead->message)
                                        <p class="mt-1 text-[11px] text-slate-600 italic line-clamp-2">"{{ $lead->message }}"</p>
                                    @endif
                                </td>

                                <!-- Date Received -->
                                <td class="px-4 py-4 text-slate-500 text-[11px] whitespace-nowrap">
                                    <strong class="text-slate-700 block">{{ $lead->created_at->format('d M Y') }}</strong>
                                    <span class="text-[10px] text-slate-400">{{ $lead->created_at->format('h:i A') }}</span>
                                </td>

                                <!-- Status Updater -->
                                <td class="px-4 py-4">
                                    <form method="POST" action="{{ route('colony-owner.colonies.leads.status', $lead->id) }}" class="flex items-center gap-2">
                                        @csrf
                                        <select name="status" onchange="this.form.submit()" class="h-8 rounded-xl border-slate-200 text-xs font-bold focus:ring-indigo-500 {{ $lead->status === 'new' ? 'bg-amber-50 text-amber-900 font-black' : ($lead->status === 'converted' ? 'bg-emerald-50 text-emerald-900 font-black' : 'bg-slate-50 text-slate-800') }}">
                                            <option value="new" {{ $lead->status === 'new' ? 'selected' : '' }}>🟡 New</option>
                                            <option value="contacted" {{ $lead->status === 'contacted' ? 'selected' : '' }}>🔵 Contacted</option>
                                            <option value="site_visit_scheduled" {{ $lead->status === 'site_visit_scheduled' ? 'selected' : '' }}>🟣 Visit Scheduled</option>
                                            <option value="converted" {{ $lead->status === 'converted' ? 'selected' : '' }}>🟢 Converted (Deal Closed)</option>
                                            <option value="lost" {{ $lead->status === 'lost' ? 'selected' : '' }}>⚪ Lost</option>
                                        </select>
                                    </form>
                                    @if($lead->notes)
                                        <p class="text-[10px] text-slate-400 mt-1 truncate max-w-xs">{{ $lead->notes }}</p>
                                    @endif
                                </td>

                                <!-- 1-Click WhatsApp & Call -->
                                <td class="px-5 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        @php
                                            $cleanPhone = preg_replace('/[^0-9]/', '', $lead->phone);
                                            if (!str_starts_with($cleanPhone, '91') && strlen($cleanPhone) === 10) {
                                                $cleanPhone = '91' . $cleanPhone;
                                            }
                                            $colonyName = $lead->colony?->name ?? 'our township';
                                            $unitMention = $lead->preferred_unit ? " ({$lead->preferred_unit})" : "";
                                            $waText = rawurlencode("Namaste {$lead->name} ji! I received your inquiry for {$colonyName}{$unitMention}. When are you free for a 2-minute call or a site visit this week?");
                                        @endphp
                                        <a href="https://wa.me/{{ $cleanPhone }}?text={{ $waText }}" target="_blank" class="inline-flex h-8 items-center justify-center gap-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 px-3 text-xs font-bold text-white shadow-sm transition" title="Direct WhatsApp Chat">
                                            <i class="fab fa-whatsapp text-sm"></i>
                                            <span>WhatsApp</span>
                                        </a>

                                        <a href="tel:{{ $lead->phone }}" class="inline-flex h-8 w-8 items-center justify-center rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 transition" title="Direct Phone Call">
                                            <i class="fas fa-phone text-xs"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($leads->hasPages())
                <div class="border-t border-slate-100 p-4">
                    {{ $leads->links() }}
                </div>
            @endif
        @endif
    </div>

</div>
@endsection

@extends('layouts.admin')

@section('title', 'Colony Buyer Leads & Enquiries')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin-shared.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin-list.css') }}">
@endpush

@section('admin-content')
<div class="space-y-5 p-5 lg:p-6">
    <!-- Header -->
    <header class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-bold text-slate-500">
                <a href="{{ route('admin.colonies.index') }}" class="hover:text-indigo-600">Colonies</a>
                <span>/</span>
                <span class="text-slate-900">Buyer Leads</span>
            </div>
            <h1 class="mt-1 text-2xl font-extrabold text-slate-950">
                Colony Enquiries & Leads
                @if($colony)
                    <span class="text-indigo-600 text-lg font-bold">({{ $colony->name }})</span>
                @endif
            </h1>
            <p class="mt-1 max-w-2xl text-sm text-slate-500">
                Incoming brochure download requests, site visit bookings, and callback leads.
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            @if($colony)
                <a href="{{ route('admin.colonies.leads') }}" class="inline-flex h-10 items-center justify-center rounded-xl border border-slate-200 bg-white px-4 text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
                    <i class="fas fa-list mr-1.5"></i> All Colonies Leads
                </a>
            @endif
            <a href="{{ route('admin.colonies.index') }}" class="inline-flex h-10 items-center justify-center rounded-xl border border-slate-200 bg-white px-4 text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
                <i class="fas fa-arrow-left mr-1.5"></i> Back to Colonies
            </a>
        </div>
    </header>

    @if(session('success'))
        <div class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-bold text-emerald-800">
            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-100"><i class="fas fa-check"></i></span>
            {{ session('success') }}
        </div>
    @endif

    <!-- Filter Bar -->
    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <form method="GET" action="{{ route('admin.colonies.leads') }}" class="grid grid-cols-1 md:grid-cols-4 gap-3">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, phone, email..." class="h-10 w-full rounded-xl border-slate-200 text-xs font-semibold text-slate-700 placeholder:text-slate-400 focus:border-indigo-500 focus:ring-indigo-500">
            </div>

            <div>
                <select name="colony" class="h-10 w-full rounded-xl border-slate-200 text-xs font-semibold text-slate-700 focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">All Colonies</option>
                    @foreach($coloniesList as $c)
                        <option value="{{ $c->id }}" {{ (request('colony') == $c->id || ($colony && $colony->id == $c->id)) ? 'selected' : '' }}>
                            {{ $c->name }} ({{ $c->city }})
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
                    <option value="lost" {{ request('status') == 'lost' ? 'selected' : '' }}>Lost / Not Interested</option>
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="inline-flex h-10 flex-1 items-center justify-center rounded-xl bg-slate-900 px-4 text-xs font-bold text-white hover:bg-slate-800 transition">
                    <i class="fas fa-filter mr-1.5"></i> Filter Leads
                </button>
                @if(request()->anyFilled(['search', 'colony', 'status']))
                    <a href="{{ route('admin.colonies.leads') }}" class="inline-flex h-10 items-center justify-center rounded-xl border border-slate-200 bg-white px-3 text-xs font-bold text-slate-600 hover:bg-slate-50 transition" title="Reset">
                        <i class="fas fa-undo"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Leads Table -->
    <div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
        @if($leads->isEmpty())
            <div class="py-16 text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600 text-xl">
                    <i class="fas fa-user-tag"></i>
                </div>
                <h3 class="mt-4 text-base font-bold text-slate-900">No leads found</h3>
                <p class="mt-1 text-xs text-slate-500">Buyer enquiries submitted from colony showcase pages will appear here.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50/80 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                            <th class="px-5 py-3.5">Lead Contact</th>
                            <th class="px-4 py-3.5">Colony & Unit</th>
                            <th class="px-4 py-3.5">Intent / Request</th>
                            <th class="px-4 py-3.5">Received On</th>
                            <th class="px-4 py-3.5">Status & Notes</th>
                            <th class="px-5 py-3.5 text-right">Quick Connect</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($leads as $lead)
                            <tr class="hover:bg-slate-50/70 transition">
                                <!-- Contact Info -->
                                <td class="px-5 py-4">
                                    <div class="font-extrabold text-slate-900 text-sm">
                                        {{ $lead->name }}
                                    </div>
                                    <div class="flex items-center gap-2 mt-0.5 text-xs text-slate-600 font-semibold">
                                        <a href="tel:{{ $lead->phone }}" class="hover:text-indigo-600">
                                            <i class="fas fa-phone text-indigo-500 text-[10px] mr-1"></i>{{ $lead->phone }}
                                        </a>
                                    </div>
                                    @if($lead->email)
                                        <div class="text-[11px] text-slate-400 mt-0.5">
                                            <i class="fas fa-envelope text-[9px] mr-1"></i>{{ $lead->email }}
                                        </div>
                                    @endif
                                </td>

                                <!-- Colony & Unit -->
                                <td class="px-4 py-4">
                                    @if($lead->colony)
                                        <a href="{{ route('colonies.show', $lead->colony->slug) }}" target="_blank" class="font-extrabold text-slate-900 hover:text-indigo-600">
                                            {{ $lead->colony->name }}
                                        </a>
                                        <p class="text-[11px] text-slate-500">{{ $lead->colony->city }}</p>
                                    @else
                                        <span class="text-slate-400 italic">Colony removed</span>
                                    @endif

                                    @if($lead->preferred_unit)
                                        <div class="mt-1 inline-flex items-center gap-1 rounded bg-slate-100 px-2 py-0.5 text-[10px] font-bold text-slate-700">
                                            <i class="fas fa-layer-group text-[9px]"></i> {{ $lead->preferred_unit }}
                                        </div>
                                    @endif
                                </td>

                                <!-- Intent & Message -->
                                <td class="px-4 py-4 max-w-xs">
                                    <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-extrabold uppercase {{ $lead->intent === 'brochure' ? 'bg-sky-100 text-sky-800' : 'bg-purple-100 text-purple-800' }}">
                                        {{ str_replace('_', ' ', $lead->intent) }}
                                    </span>
                                    @if($lead->message)
                                        <p class="mt-1 text-[11px] text-slate-600 italic">"{{ $lead->message }}"</p>
                                    @endif
                                </td>

                                <!-- Date -->
                                <td class="px-4 py-4 text-slate-500 text-[11px] whitespace-nowrap">
                                    {{ $lead->created_at->format('d M Y') }}
                                    <span class="block text-[10px] text-slate-400">{{ $lead->created_at->format('h:i A') }}</span>
                                </td>

                                <!-- Status & Notes update form -->
                                <td class="px-4 py-4">
                                    <form method="POST" action="{{ route('admin.colonies.leads.status', $lead->id) }}" class="flex items-center gap-2">
                                        @csrf
                                        <select name="status" onchange="this.form.submit()" class="h-8 rounded-lg border-slate-200 text-xs font-bold {{ $lead->status === 'new' ? 'bg-amber-50 text-amber-800' : ($lead->status === 'converted' ? 'bg-emerald-50 text-emerald-800' : 'bg-slate-50 text-slate-700') }}">
                                            <option value="new" {{ $lead->status === 'new' ? 'selected' : '' }}>New</option>
                                            <option value="contacted" {{ $lead->status === 'contacted' ? 'selected' : '' }}>Contacted</option>
                                            <option value="site_visit_scheduled" {{ $lead->status === 'site_visit_scheduled' ? 'selected' : '' }}>Visit Scheduled</option>
                                            <option value="converted" {{ $lead->status === 'converted' ? 'selected' : '' }}>Converted</option>
                                            <option value="lost" {{ $lead->status === 'lost' ? 'selected' : '' }}>Lost</option>
                                        </select>
                                    </form>
                                    @if($lead->notes)
                                        <p class="text-[10px] text-slate-400 mt-1 truncate max-w-xs">{{ $lead->notes }}</p>
                                    @endif
                                </td>

                                <!-- Connect Buttons -->
                                <td class="px-5 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        @php
                                            $cleanPhone = preg_replace('/[^0-9]/', '', $lead->phone);
                                            if (!str_starts_with($cleanPhone, '91') && strlen($cleanPhone) === 10) {
                                                $cleanPhone = '91' . $cleanPhone;
                                            }
                                            $colonyName = $lead->colony?->name ?? 'our township';
                                            $waText = rawurlencode("Namaste {$lead->name}, thank you for your enquiry regarding {$colonyName}. When would you like to schedule a site visit?");
                                        @endphp
                                        <a href="https://wa.me/{{ $cleanPhone }}?text={{ $waText }}" target="_blank" class="inline-flex h-8 items-center justify-center gap-1 rounded-lg bg-emerald-600 px-3 text-xs font-bold text-white hover:bg-emerald-700 shadow-sm transition" title="WhatsApp Lead">
                                            <i class="fab fa-whatsapp"></i> WhatsApp
                                        </a>

                                        <a href="tel:{{ $lead->phone }}" class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 transition" title="Call Lead">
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

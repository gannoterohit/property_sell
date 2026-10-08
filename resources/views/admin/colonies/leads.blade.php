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
                Colony Enquiries & Leads CRM
                @if($colony)
                    <span class="text-indigo-600 text-lg font-bold">({{ $colony->name }})</span>
                @endif
            </h1>
            <p class="mt-1 max-w-2xl text-sm text-slate-500">
                Capture, track, and convert buyer inquiries for plots, sample houses, and township developments.
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <button type="button" onclick="openAddLeadModal()" class="inline-flex h-10 items-center justify-center gap-1.5 rounded-xl bg-indigo-600 px-4 text-xs font-extrabold text-white shadow-sm hover:bg-indigo-700 transition">
                <i class="fas fa-plus"></i> Add Walk-in Lead
            </button>

            <a href="{{ route('admin.colonies.leads.export', request()->query()) }}" class="inline-flex h-10 items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-white px-4 text-xs font-bold text-slate-700 hover:bg-slate-50 shadow-sm transition">
                <i class="fas fa-file-csv text-emerald-600"></i> Export CSV
            </a>

            @if($colony)
                <a href="{{ route('admin.colonies.leads') }}" class="inline-flex h-10 items-center justify-center rounded-xl border border-slate-200 bg-white px-4 text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
                    <i class="fas fa-list mr-1.5"></i> All Colonies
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

    @if(isset($errors) && $errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm font-semibold text-rose-800">
            <p class="font-bold flex items-center gap-2"><i class="fas fa-circle-exclamation"></i> Please fix the following:</p>
            <ul class="list-disc list-inside mt-1 text-xs">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- KPI Metrics -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <article class="rounded-2xl border bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Total Leads</span>
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-100 text-slate-600"><i class="fas fa-users"></i></span>
            </div>
            <p class="mt-3 text-2xl font-extrabold text-slate-950">{{ $stats['total'] ?? 0 }}</p>
            <p class="mt-1 text-[11px] text-slate-500">All registered inquiries</p>
        </article>

        <article class="rounded-2xl border bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">New / Uncontacted</span>
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-100 text-amber-600"><i class="fas fa-bell"></i></span>
            </div>
            <p class="mt-3 text-2xl font-extrabold text-amber-600">{{ $stats['new'] ?? 0 }}</p>
            <p class="mt-1 text-[11px] text-slate-500">Needs immediate callback</p>
        </article>

        <article class="rounded-2xl border bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Site Visits Booked</span>
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-purple-100 text-purple-600"><i class="fas fa-calendar-check"></i></span>
            </div>
            <p class="mt-3 text-2xl font-extrabold text-purple-600">{{ $stats['site_visits'] ?? 0 }}</p>
            <p class="mt-1 text-[11px] text-slate-500">Colony tour scheduled</p>
        </article>

        <article class="rounded-2xl border bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Converted (Booked)</span>
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600"><i class="fas fa-circle-check"></i></span>
            </div>
            <p class="mt-3 text-2xl font-extrabold text-emerald-600">{{ $stats['converted'] ?? 0 }}</p>
            <p class="mt-1 text-[11px] text-slate-500">Plot / House booked</p>
        </article>
    </div>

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
                <p class="mt-1 text-xs text-slate-500">Buyer enquiries submitted from colony showcase pages or manual walk-ins will appear here.</p>
                <div class="mt-4">
                    <button type="button" onclick="openAddLeadModal()" class="inline-flex items-center gap-1.5 rounded-xl bg-indigo-600 px-4 py-2 text-xs font-bold text-white shadow hover:bg-indigo-700">
                        <i class="fas fa-plus"></i> Add First Lead
                    </button>
                </div>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs min-w-[960px]">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50/80 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                            <th class="px-5 py-3.5">Lead Contact</th>
                            <th class="px-4 py-3.5">Colony & Unit</th>
                            <th class="px-4 py-3.5">Intent / Request</th>
                            <th class="px-4 py-3.5">Received On</th>
                            <th class="px-4 py-3.5">Status & Remarks</th>
                            <th class="px-5 py-3.5 text-right">Connect & Action</th>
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
                                    <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-extrabold uppercase {{ $lead->intent === 'brochure' ? 'bg-sky-100 text-sky-800' : ($lead->intent === 'site_visit' ? 'bg-purple-100 text-purple-800' : 'bg-amber-100 text-amber-800') }}">
                                        {{ str_replace('_', ' ', $lead->intent) }}
                                    </span>
                                    @if($lead->source)
                                        <span class="text-[10px] text-slate-400 ml-1">({{ str_replace('_', ' ', $lead->source) }})</span>
                                    @endif
                                    @if($lead->message)
                                        <p class="mt-1 text-[11px] text-slate-600 italic line-clamp-2">"{{ $lead->message }}"</p>
                                    @endif
                                </td>

                                <!-- Date -->
                                <td class="px-4 py-4 text-slate-500 text-[11px] whitespace-nowrap">
                                    {{ $lead->created_at->format('d M Y') }}
                                    <span class="block text-[10px] text-slate-400">{{ $lead->created_at->format('h:i A') }}</span>
                                </td>

                                <!-- Status & Notes update -->
                                <td class="px-4 py-4">
                                    <div class="flex items-center gap-1.5">
                                        <form method="POST" action="{{ route('admin.colonies.leads.status', $lead->id) }}" class="inline">
                                            @csrf
                                            <select name="status" onchange="this.form.submit()" class="h-8 rounded-lg border-slate-200 text-xs font-bold {{ $lead->status === 'new' ? 'bg-amber-50 text-amber-800' : ($lead->status === 'converted' ? 'bg-emerald-50 text-emerald-800' : ($lead->status === 'site_visit_scheduled' ? 'bg-purple-50 text-purple-800' : 'bg-slate-50 text-slate-700')) }}">
                                                <option value="new" {{ $lead->status === 'new' ? 'selected' : '' }}>New</option>
                                                <option value="contacted" {{ $lead->status === 'contacted' ? 'selected' : '' }}>Contacted</option>
                                                <option value="site_visit_scheduled" {{ $lead->status === 'site_visit_scheduled' ? 'selected' : '' }}>Visit Scheduled</option>
                                                <option value="converted" {{ $lead->status === 'converted' ? 'selected' : '' }}>Converted</option>
                                                <option value="lost" {{ $lead->status === 'lost' ? 'selected' : '' }}>Lost</option>
                                            </select>
                                        </form>

                                        <button type="button" onclick="openEditNoteModal({{ $lead->id }}, '{{ addslashes($lead->name) }}', '{{ $lead->status }}', '{{ addslashes($lead->notes ?? '') }}')" class="h-8 px-2 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 text-[11px] font-bold" title="Add or Edit Notes">
                                            <i class="fas fa-comment-dots text-indigo-500"></i>
                                        </button>
                                    </div>
                                    @if($lead->notes)
                                        <p class="text-[11px] text-slate-600 mt-1 max-w-xs bg-slate-50 p-1.5 rounded border border-slate-100">
                                            <i class="fas fa-note-sticky text-amber-500 mr-1 text-[10px]"></i>{{ $lead->notes }}
                                        </p>
                                    @endif
                                </td>

                                <!-- Connect Buttons -->
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-1.5 whitespace-nowrap">
                                        @php
                                            $cleanPhone = preg_replace('/[^0-9]/', '', $lead->phone);
                                            if (!str_starts_with($cleanPhone, '91') && strlen($cleanPhone) === 10) {
                                                $cleanPhone = '91' . $cleanPhone;
                                            }
                                            $colonyName = $lead->colony?->name ?? 'our township';
                                            $waText = rawurlencode("Namaste {$lead->name}, thank you for your enquiry regarding {$colonyName}. When would you like to schedule a site visit or discuss plot details?");
                                        @endphp
                                        <a href="https://wa.me/{{ $cleanPhone }}?text={{ $waText }}" target="_blank" class="inline-flex h-8 items-center justify-center gap-1 rounded-lg bg-emerald-600 px-2.5 text-xs font-bold text-white hover:bg-emerald-700 shadow-sm transition" title="WhatsApp Lead">
                                            <i class="fab fa-whatsapp"></i>
                                        </a>

                                        <a href="tel:{{ $lead->phone }}" class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 transition" title="Call Lead">
                                            <i class="fas fa-phone text-xs"></i>
                                        </a>

                                        <form method="POST" action="{{ route('admin.colonies.leads.destroy', $lead->id) }}" onsubmit="return confirm('Are you sure you want to delete lead \'{{ $lead->name }}\'?');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-rose-200 bg-white text-rose-500 hover:bg-rose-50 transition" title="Delete Lead">
                                                <i class="fas fa-trash text-xs"></i>
                                            </button>
                                        </form>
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

<!-- ======================================================== -->
<!-- MODAL: Edit Notes / Remarks -->
<!-- ======================================================== -->
<div id="noteModal" class="fixed inset-0 z-[2000] hidden items-center justify-center bg-slate-950/70 backdrop-blur-sm p-4">
    <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl border border-slate-100">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <h3 class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
                <i class="fas fa-comment-dots text-indigo-600"></i> Lead Call Remarks
            </h3>
            <button type="button" onclick="closeNoteModal()" class="text-slate-400 hover:text-slate-600">
                <i class="fas fa-xmark"></i>
            </button>
        </div>

        <form id="noteModalForm" method="POST" action="" class="mt-4 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Lead Name</label>
                <input type="text" id="modalLeadName" disabled class="w-full rounded-xl border-slate-200 bg-slate-50 text-xs font-bold text-slate-600">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Status</label>
                <select name="status" id="modalLeadStatus" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="new">New</option>
                    <option value="contacted">Contacted</option>
                    <option value="site_visit_scheduled">Site Visit Scheduled</option>
                    <option value="converted">Converted (Booked)</option>
                    <option value="lost">Lost / Not Interested</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Telecalling / Discussion Notes</label>
                <textarea name="notes" id="modalLeadNotes" rows="4" placeholder="e.g. Client looking for 1000 sqft East-facing plot, SBI loan needed. Scheduled visit on Sunday 11 AM." class="w-full rounded-xl border-slate-200 text-xs font-medium focus:border-indigo-500 focus:ring-indigo-500"></textarea>
            </div>

            <div class="flex items-center justify-end gap-2 pt-2">
                <button type="button" onclick="closeNoteModal()" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50">
                    Cancel
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-xs font-extrabold text-white shadow">
                    Save Remarks
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ======================================================== -->
<!-- MODAL: Add Walk-in / Phone Lead -->
<!-- ======================================================== -->
<div id="addLeadModal" class="fixed inset-0 z-[2000] hidden items-center justify-center bg-slate-950/70 backdrop-blur-sm p-4">
    <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl border border-slate-100">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <h3 class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
                <i class="fas fa-user-plus text-indigo-600"></i> Record Walk-in / Phone Lead
            </h3>
            <button type="button" onclick="closeAddLeadModal()" class="text-slate-400 hover:text-slate-600">
                <i class="fas fa-xmark"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('admin.colonies.leads.store') }}" class="mt-4 space-y-3.5">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Select Colony / Township <span class="text-rose-500">*</span></label>
                <select name="colony_id" required class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">-- Select Colony --</option>
                    @foreach($coloniesList as $c)
                        <option value="{{ $c->id }}" {{ (request('colony') == $c->id || ($colony && $colony->id == $c->id)) ? 'selected' : '' }}>
                            {{ $c->name }} ({{ $c->city }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Buyer Full Name <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" required placeholder="e.g. Ramesh Patel" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Mobile Number <span class="text-rose-500">*</span></label>
                    <input type="text" name="phone" required placeholder="e.g. 9826012345" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Inquiry Intent <span class="text-rose-500">*</span></label>
                    <select name="intent" required class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="site_visit">Site Visit Request</option>
                        <option value="price_quote">Price Quote</option>
                        <option value="walk_in">Office / Site Walk-in</option>
                        <option value="callback">Callback Request</option>
                        <option value="brochure">Brochure Download</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Status <span class="text-rose-500">*</span></label>
                    <select name="status" required class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="new">New (Uncontacted)</option>
                        <option value="contacted">Contacted</option>
                        <option value="site_visit_scheduled">Site Visit Scheduled</option>
                        <option value="converted">Converted (Booked)</option>
                        <option value="lost">Lost</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Interested Unit / Plot Size</label>
                    <input type="text" name="preferred_unit" placeholder="e.g. 1000 sqft corner plot" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Email Address (Optional)</label>
                    <input type="email" name="email" placeholder="client@example.com" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Initial Remarks / Notes</label>
                <textarea name="notes" rows="3" placeholder="e.g. Walked into site office with family. Looking for immediate registry." class="w-full rounded-xl border-slate-200 text-xs font-medium focus:border-indigo-500 focus:ring-indigo-500"></textarea>
            </div>

            <div class="flex items-center justify-end gap-2 pt-2">
                <button type="button" onclick="closeAddLeadModal()" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50">
                    Cancel
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-xs font-extrabold text-white shadow">
                    Save Lead
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openEditNoteModal(leadId, name, status, notes) {
    const modal = document.getElementById('noteModal');
    const form = document.getElementById('noteModalForm');
    form.action = "{{ url('admin/colonies/leads') }}/" + leadId + "/status";
    document.getElementById('modalLeadName').value = name;
    document.getElementById('modalLeadStatus').value = status;
    document.getElementById('modalLeadNotes').value = notes;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeNoteModal() {
    const modal = document.getElementById('noteModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function openAddLeadModal() {
    const modal = document.getElementById('addLeadModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeAddLeadModal() {
    const modal = document.getElementById('addLeadModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}
</script>
@endpush
@endsection

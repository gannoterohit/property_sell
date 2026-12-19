@extends('layouts.colony-owner')

@section('title', 'Enquiries & Leads')

@section('colony-owner-content')
<div class="w-full space-y-5 p-4 sm:p-5 lg:p-6">
    {{-- Header --}}
    <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="owner-theme-text text-[10px] font-extrabold uppercase tracking-[.18em]">Direct Inquiries</p>
            <h1 class="mt-1 text-2xl font-extrabold text-slate-900">Colony Buyer Leads</h1>
            <p class="mt-1 text-sm text-slate-500">Track buyer inquiries, brochure downloads, and site visit requests for your colonies.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('colony-owner.colonies.leads.export', request()->query()) }}" class="inline-flex h-10 items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 text-xs font-bold text-slate-700 shadow-sm hover:bg-slate-50 transition">
                <i class="fas fa-file-csv text-emerald-600"></i>
                <span>Export CSV</span>
            </a>
            <a href="{{ route('colony-owner.colonies.index') }}" class="inline-flex h-10 items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 text-xs font-bold text-slate-700 shadow-sm hover:bg-slate-50 transition">
                <i class="fas fa-map-location-dot owner-theme-text"></i>
                <span>My Colonies</span>
            </a>
        </div>
    </header>

    @if(session('success'))
        <div class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-bold text-emerald-800">
            <i class="fas fa-circle-check text-emerald-600"></i>{{ session('success') }}
        </div>
    @endif

    {{-- Lead KPI Cards --}}
    <section class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-6">
        @foreach([
            ['Total', $leadStats['total'] ?? 0, 'fa-users', 'owner-theme-soft', 'text-slate-900'],
            ['New', $leadStats['new'] ?? 0, 'fa-bell', 'bg-amber-50 text-amber-600', 'text-amber-700'],
            ['Contacted', $leadStats['contacted'] ?? 0, 'fa-phone-volume', 'bg-sky-50 text-sky-600', 'text-sky-700'],
            ['Site Visits', $leadStats['site_visit_scheduled'] ?? 0, 'fa-calendar-check', 'bg-purple-50 text-purple-600', 'text-purple-700'],
            ['Converted', $leadStats['converted'] ?? 0, 'fa-circle-check', 'bg-emerald-50 text-emerald-600', 'text-emerald-700'],
            ['Lost', $leadStats['lost'] ?? 0, 'fa-circle-xmark', 'bg-slate-100 text-slate-500', 'text-slate-600'],
        ] as [$label, $val, $icon, $iconCls, $valCls])
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">{{ $label }}</span>
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl {{ $iconCls }}"><i class="fas {{ $icon }} text-xs"></i></span>
                </div>
                <p class="mt-2.5 text-2xl font-extrabold {{ $valCls }}">{{ $val }}</p>
            </div>
        @endforeach
    </section>

    {{-- Filters & Search --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <form method="GET" action="{{ route('colony-owner.colonies.leads') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <div class="relative">
                <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, phone, email..." class="owner-input-focus h-10 w-full rounded-xl border-slate-200 pl-9 text-xs font-semibold text-slate-700">
            </div>
            <select name="colony_id" class="owner-input-focus h-10 w-full rounded-xl border-slate-200 text-xs font-semibold text-slate-700">
                <option value="">All My Colonies</option>
                @foreach($myColonies as $colony)
                    <option value="{{ $colony->id }}" @selected(request('colony_id') == $colony->id)>{{ $colony->name }} ({{ $colony->city }})</option>
                @endforeach
            </select>
            <select name="status" class="owner-input-focus h-10 w-full rounded-xl border-slate-200 text-xs font-semibold text-slate-700">
                <option value="">All Statuses</option>
                <option value="new" @selected(request('status') == 'new')>New (Uncontacted)</option>
                <option value="contacted" @selected(request('status') == 'contacted')>Contacted</option>
                <option value="site_visit_scheduled" @selected(request('status') == 'site_visit_scheduled')>Site Visit Scheduled</option>
                <option value="converted" @selected(request('status') == 'converted')>Converted (Booked)</option>
                <option value="lost" @selected(request('status') == 'lost')>Lost / Cold</option>
            </select>
            <div class="flex gap-2">
                <button type="submit" class="owner-theme-bg inline-flex h-10 flex-1 items-center justify-center gap-1.5 rounded-xl px-4 text-xs font-bold shadow-sm transition">
                    <i class="fas fa-filter"></i> Filter
                </button>
                @if(request()->anyFilled(['search', 'colony_id', 'status']))
                    <a href="{{ route('colony-owner.colonies.leads') }}" class="inline-flex h-10 items-center justify-center rounded-xl border border-slate-200 bg-white px-3 text-xs font-bold text-slate-600 hover:bg-slate-50" title="Reset Filters">
                        <i class="fas fa-rotate-left"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Leads Table --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        @if($leads->isEmpty())
            <div class="px-4 py-16 text-center">
                <div class="owner-theme-soft mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl text-xl">
                    <i class="fas fa-inbox"></i>
                </div>
                <h3 class="text-base font-extrabold text-slate-900">No Buyer Leads Found</h3>
                <p class="mx-auto mt-1 max-w-sm text-xs text-slate-500">When buyers submit brochure requests or inquiry forms on your colony showcase pages, they will appear here.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[920px] border-collapse text-left text-xs">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
                            <th class="px-5 py-3.5">Customer / Contact</th>
                            <th class="px-4 py-3.5">Colony &amp; Preferred Unit</th>
                            <th class="px-4 py-3.5">Intent / Message</th>
                            <th class="px-4 py-3.5">Date</th>
                            <th class="px-4 py-3.5">Status &amp; Notes</th>
                            <th class="px-5 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($leads as $lead)
                            @php
                                $cleanPhone = preg_replace('/[^0-9]/', '', $lead->phone);
                                if (!str_starts_with($cleanPhone, '91') && strlen($cleanPhone) === 10) {
                                    $cleanPhone = '91' . $cleanPhone;
                                }
                                $colonyName = $lead->colony?->name ?? 'our township';
                                $unitMention = $lead->preferred_unit ? " ({$lead->preferred_unit})" : "";
                                $waText = rawurlencode("Namaste {$lead->name} ji! I received your inquiry for {$colonyName}{$unitMention}. When are you free for a call or site visit?");
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-5 py-4">
                                    <div class="text-sm font-extrabold text-slate-900">{{ $lead->name }}</div>
                                    <a href="tel:{{ $lead->phone }}" class="mt-0.5 block text-xs font-semibold text-slate-700 hover:underline">
                                        <i class="fas fa-phone owner-theme-text mr-1 text-[10px]"></i>{{ $lead->phone }}
                                    </a>
                                    @if($lead->email)
                                        <div class="mt-0.5 text-[11px] text-slate-400"><i class="fas fa-envelope mr-1 text-[9px]"></i>{{ $lead->email }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-4">
                                    @if($lead->colony)
                                        <a href="{{ route('colony-owner.colonies.show', $lead->colony) }}" class="font-extrabold text-slate-900 hover:underline">{{ $lead->colony->name }}</a>
                                        <p class="text-[11px] text-slate-400">{{ $lead->colony->city }}</p>
                                    @else
                                        <span class="italic text-slate-400">Colony removed</span>
                                    @endif
                                    @if($lead->preferred_unit)
                                        <div class="mt-1 inline-flex items-center gap-1 rounded-lg bg-slate-100 px-2 py-0.5 text-[10px] font-bold text-slate-700">
                                            <i class="fas fa-layer-group owner-theme-text text-[9px]"></i>{{ $lead->preferred_unit }}
                                        </div>
                                    @endif
                                </td>
                                <td class="max-w-xs px-4 py-4">
                                    <span class="inline-flex rounded-md px-2 py-0.5 text-[10px] font-extrabold uppercase {{ $lead->intent === 'brochure' ? 'bg-emerald-50 text-emerald-700' : 'bg-sky-50 text-sky-700' }}">
                                        {{ str_replace('_', ' ', $lead->intent ?: 'enquiry') }}
                                    </span>
                                    @if($lead->message)
                                        <p class="mt-1 line-clamp-2 text-[11px] italic text-slate-600">"{{ $lead->message }}"</p>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-4 py-4 text-[11px] text-slate-500">
                                    <strong class="block text-slate-700">{{ $lead->created_at?->format('d M Y') }}</strong>
                                    <span class="text-[10px] text-slate-400">{{ $lead->created_at?->format('h:i A') }}</span>
                                </td>
                                <td class="px-4 py-4">
                                    <form method="POST" action="{{ route('colony-owner.colonies.leads.status', $lead->id) }}" class="space-y-1.5">
                                        @csrf
                                        <select name="status" onchange="this.form.submit()" class="h-8 rounded-xl border-slate-200 text-[11px] font-bold {{ $lead->status === 'new' ? 'bg-amber-50 text-amber-800' : ($lead->status === 'converted' ? 'bg-emerald-50 text-emerald-800' : ($lead->status === 'site_visit_scheduled' ? 'bg-purple-50 text-purple-800' : 'bg-slate-50 text-slate-700')) }}">
                                            <option value="new" @selected($lead->status === 'new')>New</option>
                                            <option value="contacted" @selected($lead->status === 'contacted')>Contacted</option>
                                            <option value="site_visit_scheduled" @selected($lead->status === 'site_visit_scheduled')>Site Visit Scheduled</option>
                                            <option value="converted" @selected($lead->status === 'converted')>Converted</option>
                                            <option value="lost" @selected($lead->status === 'lost')>Lost</option>
                                        </select>
                                    </form>
                                    @if($lead->notes)
                                        <p class="mt-1 max-w-[200px] truncate text-[10px] text-slate-400" title="{{ $lead->notes }}">{{ $lead->notes }}</p>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" onclick="openLeadNoteModal({{ $lead->id }}, {{ Js::from($lead->name) }}, {{ Js::from($lead->status) }}, {{ Js::from($lead->notes ?? '') }})" class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50" title="Update status &amp; notes">
                                            <i class="fas fa-note-sticky text-xs"></i>
                                        </button>
                                        <a href="https://wa.me/{{ $cleanPhone }}?text={{ $waText }}" target="_blank" class="inline-flex h-8 items-center gap-1.5 rounded-lg bg-emerald-600 px-3 text-xs font-bold text-white hover:bg-emerald-700 transition" title="WhatsApp">
                                            <i class="fab fa-whatsapp"></i><span class="hidden xl:inline">WhatsApp</span>
                                        </a>
                                        <a href="tel:{{ $lead->phone }}" class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50" title="Call">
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
                <div class="border-t border-slate-100 p-4">{{ $leads->links() }}</div>
            @endif
        @endif
    </div>
</div>

{{-- Notes & Status Modal --}}
<div id="leadNoteModal" class="hidden fixed inset-0 z-[70] flex items-center justify-center bg-slate-900/50 p-4 backdrop-blur-sm">
    <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-5 shadow-2xl">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div>
                <h3 class="text-sm font-extrabold text-slate-900">Update Lead Follow-up</h3>
                <p id="leadNoteName" class="text-xs text-slate-500"></p>
            </div>
            <button type="button" onclick="closeLeadNoteModal()" class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100"><i class="fas fa-times"></i></button>
        </div>
        <form id="leadNoteForm" method="POST" action="" class="mt-4 space-y-4">
            @csrf
            <div>
                <label class="mb-1 block text-xs font-bold text-slate-700">Status</label>
                <select id="leadNoteStatus" name="status" class="owner-input-focus h-10 w-full rounded-xl border-slate-200 text-xs font-bold text-slate-800">
                    <option value="new">New</option>
                    <option value="contacted">Contacted</option>
                    <option value="site_visit_scheduled">Site Visit Scheduled</option>
                    <option value="converted">Converted</option>
                    <option value="lost">Lost</option>
                </select>
            </div>
            <div>
                <label class="mb-1 block text-xs font-bold text-slate-700">Follow-up Notes</label>
                <textarea id="leadNoteText" name="notes" rows="4" maxlength="500" class="owner-input-focus w-full rounded-xl border-slate-200 p-3 text-xs text-slate-800" placeholder="Add call summary, visit date, or buyer preference..."></textarea>
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeLeadNoteModal()" class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-50">Cancel</button>
                <button type="submit" class="owner-theme-bg rounded-xl px-5 py-2 text-xs font-bold shadow-sm">Save Update</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
const leadStatusBaseUrl = @json(url('colony-owner/colonies/leads'));
function openLeadNoteModal(id, name, status, notes) {
    document.getElementById('leadNoteForm').action = `${leadStatusBaseUrl}/${id}/status`;
    document.getElementById('leadNoteName').textContent = name;
    document.getElementById('leadNoteStatus').value = status || 'new';
    document.getElementById('leadNoteText').value = notes || '';
    document.getElementById('leadNoteModal').classList.remove('hidden');
}
function closeLeadNoteModal() {
    document.getElementById('leadNoteModal').classList.add('hidden');
}
</script>
@endpush
@endsection

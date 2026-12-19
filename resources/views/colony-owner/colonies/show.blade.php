@extends('layouts.colony-owner')

@section('title', $colony->name . ' — Colony Details')

@section('colony-owner-content')
<div class="w-full space-y-5 p-4 sm:p-5 lg:p-6">
    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
        <div>
            <nav class="text-xs font-semibold text-slate-400 flex items-center gap-1.5 mb-1">
                <a href="{{ route('colony-owner.colonies.index') }}" class="hover:text-indigo-600">My Colonies</a>
                <i class="fas fa-chevron-right text-[9px]"></i>
                <span class="text-slate-700 truncate max-w-[260px]">{{ $colony->name }}</span>
            </nav>
            <div class="flex flex-wrap items-center gap-2">
                <h1 class="text-2xl font-extrabold text-slate-900">{{ $colony->name }}</h1>
                @php
                    $badge = match($colony->status) {
                        'active' => ['bg-emerald-50 text-emerald-700 border-emerald-200', 'Approved & Live'],
                        'pending_verification' => ['bg-amber-50 text-amber-700 border-amber-200', 'Pending Review'],
                        'rejected' => ['bg-rose-50 text-rose-700 border-rose-200', 'Needs Correction'],
                        'inactive' => ['bg-slate-100 text-slate-700 border-slate-200', 'Paused'],
                        'sold_out' => ['bg-rose-50 text-rose-700 border-rose-200', 'Sold Out'],
                        default => ['bg-slate-100 text-slate-700 border-slate-200', ucfirst(str_replace('_', ' ', $colony->status))],
                    };
                @endphp
                <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-[11px] font-extrabold {{ $badge[0] }}">{{ $badge[1] }}</span>
            </div>
            <p class="mt-1 text-xs text-slate-500"><i class="fas fa-location-dot text-rose-400 mr-1"></i>{{ $colony->address }}, {{ $colony->city }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            @if($colony->isPubliclyVisible())
                <a href="{{ route('colonies.show', $colony->slug) }}" target="_blank" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50"><i class="fas fa-arrow-up-right-from-square"></i>Public Page</a>
            @endif
            <a href="{{ route('colony-owner.colonies.leads', ['colony_id' => $colony->id]) }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50"><i class="fas fa-user-tag text-indigo-600"></i>Enquiries ({{ $colony->enquiries_count }})</a>
            <a href="{{ route('colony-owner.colonies.edit', $colony) }}" class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2 text-xs font-bold text-white hover:bg-indigo-700"><i class="fas fa-pen"></i>{{ $colony->status === 'rejected' ? 'Correct & Resubmit' : 'Edit Colony' }}</a>
        </div>
    </div>

    @if($colony->status === 'rejected' && $colony->rejection_reason)
        <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-900">
            <strong class="block mb-1"><i class="fas fa-circle-exclamation mr-1"></i>Admin Rejection Reason</strong>
            <p class="whitespace-pre-line text-xs leading-6">{{ $colony->rejection_reason }}</p>
        </div>
    @elseif($colony->status === 'pending_verification')
        <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 text-xs font-semibold text-amber-900">
            <i class="fas fa-clock mr-1.5"></i>This colony is currently awaiting Admin verification before it becomes visible to buyers.
        </div>
    @endif

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        @foreach([
            ['Total Views', number_format($colony->views_count), 'fa-eye', 'text-amber-600 bg-amber-50'],
            ['Buyer Enquiries', $colony->enquiries_count, 'fa-user-tag', 'text-indigo-600 bg-indigo-50'],
            ['Total Plots / Units', $colony->total_units ?? '—', 'fa-cubes', 'text-slate-700 bg-slate-100'],
            ['Price Range', $colony->formatted_price_range, 'fa-indian-rupee-sign', 'text-emerald-600 bg-emerald-50'],
        ] as [$label, $val, $icon, $cls])
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex items-start justify-between gap-2">
                    <div><p class="text-[10px] font-bold uppercase text-slate-400">{{ $label }}</p><p class="mt-2 text-lg font-extrabold text-slate-900">{{ $val }}</p></div>
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl {{ $cls }}"><i class="fas {{ $icon }} text-xs"></i></span>
                </div>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-5">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-sm font-extrabold text-slate-900 mb-3">Colony Overview & Specifications</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    @foreach([
                        ['Project Type', $colony->type_label],
                        ['Developer', $colony->developer_name ?: '—'],
                        ['City / Locality', trim(($colony->locality ? $colony->locality . ', ' : '') . $colony->city)],
                        ['Total Area', $colony->total_area ? $colony->total_area . ' Acres' : '—'],
                        ['Road Width', $colony->road_width_ft ? $colony->road_width_ft . ' ft' : '—'],
                        ['RERA Approved', $colony->rera_approved ? 'Yes (' . ($colony->rera_number ?: '—') . ')' : 'No'],
                        ['TNCP Approved', $colony->tncp_approved ? 'Yes' : 'No'],
                        ['Bank Approved', $colony->bank_approved ? 'Yes (' . ($colony->approved_banks ?: '—') . ')' : 'No'],
                        ['Contact Person', $colony->contact_person ?: '—'],
                        ['Contact Phone', $colony->developer_phone ?: '—'],
                    ] as [$k, $v])
                        <div class="flex gap-2"><span class="w-32 shrink-0 font-bold text-slate-500">{{ $k }}:</span><span class="font-semibold text-slate-800">{{ $v }}</span></div>
                    @endforeach
                </div>
                @if($colony->description)
                    <div class="mt-4 pt-4 border-t border-slate-100 text-xs leading-6 text-slate-600 whitespace-pre-line">{{ $colony->description }}</div>
                @endif
            </section>

            @if(is_array($colony->amenities) && count($colony->amenities))
                <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h2 class="text-sm font-extrabold text-slate-900 mb-3">Amenities</h2>
                    <div class="flex flex-wrap gap-2">
                        @foreach($colony->amenities as $am)
                            <span class="rounded-xl bg-emerald-50 border border-emerald-100 px-3 py-1.5 text-[11px] font-bold text-emerald-800">{{ $am }}</span>
                        @endforeach
                    </div>
                </section>
            @endif

            @if(is_array($colony->gallery_images) && count($colony->gallery_images))
                <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h2 class="text-sm font-extrabold text-slate-900 mb-3">Gallery Images ({{ count($colony->gallery_images) }})</h2>
                    <div class="grid grid-cols-3 sm:grid-cols-5 gap-2">
                        @foreach($colony->gallery_images as $img)
                            <a href="{{ asset('storage/' . $img) }}" target="_blank" class="h-20 rounded-xl overflow-hidden border border-slate-200 bg-slate-100 block">
                                <img src="{{ asset('storage/' . $img) }}" class="w-full h-full object-cover" loading="lazy">
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>

        <aside class="space-y-5">
            @if($colony->cover_image)
                <section class="rounded-2xl border border-slate-200 bg-white overflow-hidden shadow-sm">
                    <p class="px-4 py-2.5 border-b border-slate-100 text-[10px] font-extrabold uppercase text-slate-400">Cover Image</p>
                    <img src="{{ $colony->cover_image_url }}" alt="{{ $colony->name }}" class="w-full h-48 object-cover">
                </section>
            @endif
            @if($colony->master_layout_image)
                <section class="rounded-2xl border border-slate-200 bg-white overflow-hidden shadow-sm">
                    <p class="px-4 py-2.5 border-b border-slate-100 text-[10px] font-extrabold uppercase text-slate-400">Master Layout (Naksha)</p>
                    <a href="{{ $colony->master_layout_url }}" target="_blank"><img src="{{ $colony->master_layout_url }}" alt="Master Layout" class="w-full max-h-56 object-contain bg-slate-50 p-2"></a>
                </section>
            @endif
            @if($colony->brochure_file)
                <a href="{{ $colony->brochure_url }}" target="_blank" class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm hover:bg-slate-50">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-rose-50 text-rose-600"><i class="fas fa-file-pdf"></i></span>
                    <div class="min-w-0 flex-1"><p class="text-[10px] font-bold uppercase text-slate-400">Brochure PDF</p><p class="text-xs font-bold text-rose-600 truncate">Download / View</p></div>
                </a>
            @endif

            <section class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
                <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between">
                    <h2 class="text-sm font-extrabold text-slate-900">Recent Enquiries</h2>
                    <a href="{{ route('colony-owner.colonies.leads', ['colony_id' => $colony->id]) }}" class="text-[11px] font-bold text-indigo-600">View all</a>
                </div>
                @forelse($recentEnquiries as $enq)
                    <div class="px-4 py-3 border-b border-slate-50 last:border-0 text-xs">
                        <p class="font-extrabold text-slate-900">{{ $enq->name }}</p>
                        <p class="text-slate-500 mt-0.5">{{ $enq->phone }}</p>
                        <p class="text-[10px] text-slate-400 mt-1">{{ ucfirst(str_replace('_', ' ', $enq->status)) }} · {{ $enq->created_at?->diffForHumans() }}</p>
                    </div>
                @empty
                    <p class="px-4 py-8 text-center text-xs text-slate-400">No enquiries yet.</p>
                @endforelse
            </section>
        </aside>
    </div>
</div>
@endsection

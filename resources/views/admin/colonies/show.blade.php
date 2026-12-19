@extends('layouts.admin')

@section('title', 'Colony: ' . $colony->name . ' — Admin')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin-shared.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin-misc.css') }}">
@endpush

@section('admin-content')
<div class="space-y-5 p-5 lg:p-6">

    {{-- Breadcrumb & Header --}}
    <header class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <nav class="text-[11px] text-slate-400 font-semibold flex items-center gap-1.5 mb-1">
                <a href="{{ route('admin.colonies.index') }}" class="hover:text-slate-700 transition">Colonies</a>
                <i class="fas fa-chevron-right text-[9px]"></i>
                <span class="text-slate-700 truncate max-w-[240px]">{{ $colony->name }}</span>
            </nav>
            <h1 class="text-xl font-extrabold text-slate-900 flex flex-wrap items-center gap-2">
                {{ $colony->name }}
                @if($colony->is_featured)
                    <span class="inline-flex items-center gap-1 rounded-full bg-amber-100 px-2.5 py-0.5 text-[10px] font-extrabold text-amber-800">
                        <i class="fas fa-star text-[9px]"></i> VIP Spotlight
                    </span>
                @endif
                @php
                    $statusBadgeClass = match ($colony->status) {
                        'active' => 'bg-emerald-100 text-emerald-800',
                        'pending_verification' => 'bg-amber-100 text-amber-800',
                        'draft' => 'bg-slate-100 text-slate-700',
                        'inactive' => 'bg-slate-200 text-slate-700',
                        'sold_out' => 'bg-amber-100 text-amber-800',
                        default => 'bg-rose-100 text-rose-800',
                    };
                @endphp
                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[10px] font-extrabold {{ $statusBadgeClass }}">
                    {{ ucfirst(str_replace('_', ' ', $colony->status)) }}
                </span>
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                <i class="fas fa-location-dot mr-1 text-rose-400"></i>
                {{ $colony->address }}, {{ $colony->city }}
                @if($colony->landmark) &nbsp;&middot;&nbsp; Near {{ $colony->landmark }} @endif
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
            @if($colony->slug)
                <a href="{{ route('colonies.show', $colony->slug) }}" target="_blank"
                   class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-bold text-slate-600 hover:bg-slate-50 transition shadow-sm">
                    <i class="fas fa-arrow-up-right-from-square text-[10px]"></i> View Public Page
                </a>
            @endif
            <form method="POST" action="{{ route('admin.colonies.toggle-featured', $colony) }}" class="inline">
                @csrf
                <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl border
                    {{ $colony->is_featured ? 'border-amber-300 bg-amber-50 text-amber-700 hover:bg-amber-100' : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50' }}
                    px-3.5 py-2 text-xs font-bold transition shadow-sm">
                    <i class="fas fa-star text-[10px]"></i>
                    {{ $colony->is_featured ? 'Remove Spotlight' : 'Set VIP Spotlight' }}
                </button>
            </form>
            <a href="{{ route('admin.colonies.edit', $colony) }}"
               class="inline-flex items-center gap-1.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 px-4 py-2 text-xs font-extrabold text-white shadow-sm transition">
                <i class="fas fa-pen text-[10px]"></i> Edit Colony
            </a>
            @if($colony->status === 'pending_verification' && !$colony->is_verified && $colony->verification_status === 'pending' && (auth()->user()->isSuperAdmin() || auth()->user()->hasAdminPermission('colonies.approve')))
                <form method="POST" action="{{ route('admin.colonies.approve', $colony) }}" class="inline">
                    @csrf
                    <button class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-3.5 py-2 text-xs font-extrabold text-white shadow-sm hover:bg-emerald-700">
                        <i class="fas fa-circle-check"></i> Approve & Publish
                    </button>
                </form>
            @endif
            @if($colony->status === 'active' && (auth()->user()->isSuperAdmin() || auth()->user()->hasAdminPermission('colonies.publish')))
                <form method="POST" action="{{ route('admin.colonies.toggle-status', $colony) }}" class="inline">
                    @csrf
                    <button class="inline-flex items-center gap-1.5 rounded-xl border border-amber-300 bg-amber-50 px-3.5 py-2 text-xs font-extrabold text-amber-800 hover:bg-amber-100">
                        <i class="fas fa-pause"></i> Pause Colony
                    </button>
                </form>
            @elseif($colony->status === 'inactive' && $colony->is_verified && $colony->verification_status === 'verified' && (auth()->user()->isSuperAdmin() || auth()->user()->hasAdminPermission('colonies.publish')))
                <form method="POST" action="{{ route('admin.colonies.toggle-status', $colony) }}" class="inline">
                    @csrf
                    <button class="inline-flex items-center gap-1.5 rounded-xl border border-emerald-300 bg-emerald-50 px-3.5 py-2 text-xs font-extrabold text-emerald-800 hover:bg-emerald-100">
                        <i class="fas fa-play"></i> Republish Colony
                    </button>
                </form>
            @endif
        </div>
    </header>

    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-bold text-emerald-800 flex items-center gap-2">
            <i class="fas fa-circle-check text-emerald-600"></i> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-bold text-rose-800">{{ session('error') }}</div>
    @endif
    @if($colony->status === 'rejected' && $colony->rejection_reason)
        <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-xs text-rose-900">
            <strong class="block mb-1">Rejection reason</strong>{{ $colony->rejection_reason }}
        </div>
    @endif
    @if(in_array($colony->status, ['pending_verification', 'draft'], true) && (auth()->user()->isSuperAdmin() || auth()->user()->hasAdminPermission('colonies.reject')))
        <form method="POST" action="{{ route('admin.colonies.reject', $colony) }}" class="rounded-2xl border border-rose-200 bg-white p-4 shadow-sm">
            @csrf
            <label for="rejection_reason" class="mb-2 block text-xs font-extrabold text-slate-800">Reject submission with a reason</label>
            <textarea id="rejection_reason" name="rejection_reason" required minlength="5" maxlength="1000" rows="3" class="w-full rounded-xl border-slate-200 text-sm" placeholder="Explain what the owner needs to correct."></textarea>
            @error('rejection_reason')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            <button class="mt-3 rounded-xl bg-rose-600 px-4 py-2 text-xs font-extrabold text-white hover:bg-rose-700">Reject and send back for correction</button>
        </form>
    @endif

    {{-- Quick Stats Row --}}
    <section class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        @foreach([
            ['Total Rooms Listed', $colony->rooms->count(),      'fa-building',           'bg-indigo-50 text-indigo-600'],
            ['Enquiries / Leads',  $colony->enquiries->count(),  'fa-user-tag',           'bg-teal-50 text-teal-600'],
            ['Total Units',        $colony->total_plots ?? '—',  'fa-cubes',              'bg-amber-50 text-amber-600'],
            ['Price Range',        $colony->formatted_price_range,'fa-indian-rupee-sign', 'bg-emerald-50 text-emerald-600'],
        ] as [$label, $value, $icon, $color])
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <p class="text-[10px] font-bold uppercase text-slate-400">{{ $label }}</p>
                        <p class="mt-2 text-xl font-extrabold text-slate-900">{{ $value }}</p>
                    </div>
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl {{ $color }}">
                        <i class="fas {{ $icon }} text-sm"></i>
                    </span>
                </div>
            </div>
        @endforeach
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        {{-- Left Column: Colony Details --}}
        <div class="lg:col-span-2 space-y-5">

            {{-- Overview / Description --}}
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-sm font-extrabold text-slate-900 mb-4 flex items-center gap-2">
                    <i class="fas fa-info-circle text-indigo-500"></i> Colony Overview
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-3 text-xs">
                    @foreach([
                        ['Project Type',    $colony->type_label],
                        ['City',            $colony->city],
                        ['Developer',       $colony->developer_name ?: '—'],
                        ['Contact Person',  $colony->contact_person ?: '—'],
                        ['Contact Phone',   $colony->contact_phone ?: '—'],
                        ['WhatsApp',        $colony->contact_whatsapp ?: '—'],
                        ['Total Area',      $colony->total_acres ? $colony->total_acres . ' Acres' : '—'],
                        ['Road Width',      $colony->road_width_ft ? $colony->road_width_ft . ' ft' : '—'],
                        ['Plot Size Range', $colony->plot_min_size ? number_format($colony->plot_min_size) . ' – ' . number_format($colony->plot_max_size) . ' sq.ft' : '—'],
                        ['Possession',      $colony->possession_date ?: 'Immediate'],
                        ['RERA Approved',   $colony->rera_approved ? 'Yes (' . ($colony->rera_number ?: '—') . ')' : 'No'],
                        ['Assigned User',   ($colony->user?->name ?? '—') . ' (' . ucfirst($colony->user?->role ?? '—') . ')'],
                        ['Created At',      $colony->created_at?->format('d M Y, h:i A')],
                        ['Last Updated',    $colony->updated_at?->format('d M Y, h:i A')],
                    ] as [$label, $val])
                        <div class="flex gap-2">
                            <span class="font-bold text-slate-500 shrink-0 w-36">{{ $label }}:</span>
                            <span class="text-slate-800 font-semibold">
                                @if($label === 'Assigned User' && $colony->user?->role === 'colony_owner')
                                    <a href="{{ route('admin.colony-owners.show', $colony->user) }}" class="text-indigo-600 hover:underline">{{ $val }}</a>
                                @else
                                    {{ $val }}
                                @endif
                            </span>
                        </div>
                    @endforeach
                </div>

                @if($colony->overview)
                    <div class="mt-4 pt-4 border-t border-slate-100">
                        <p class="text-[10px] font-extrabold uppercase text-slate-400 mb-1">Description / Overview</p>
                        <p class="text-xs text-slate-600 leading-relaxed">{{ $colony->overview }}</p>
                    </div>
                @endif

                @if(is_array($colony->highlights) && count($colony->highlights))
                    <div class="mt-4 pt-4 border-t border-slate-100">
                        <p class="text-[10px] font-extrabold uppercase text-slate-400 mb-2">Key Highlights</p>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach($colony->highlights as $hl)
                                <span class="inline-flex items-center gap-1 rounded-lg bg-slate-100 px-2.5 py-1 text-[11px] font-bold text-slate-700">
                                    <i class="fas fa-check text-emerald-500 text-[9px]"></i> {{ $hl }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </section>

            {{-- Unit Configurations --}}
            @if(is_array($colony->unit_configurations) && count($colony->unit_configurations))
                <section class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-100">
                        <h2 class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
                            <i class="fas fa-cubes text-amber-500"></i> Unit Configurations
                        </h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-xs text-left min-w-[800px]">
                            <thead>
                                <tr class="bg-slate-50 text-slate-500 font-extrabold uppercase text-[10px] border-b border-slate-100">
                                    <th class="px-5 py-3">Type</th>
                                    <th class="px-4 py-3">Name / Config</th>
                                    <th class="px-4 py-3">Dimension</th>
                                    <th class="px-4 py-3">Area</th>
                                    <th class="px-4 py-3">Facing</th>
                                    <th class="px-5 py-3">Price</th>
                                    <th class="px-4 py-3">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @foreach($colony->unit_configurations as $unit)
                                    <tr class="hover:bg-slate-50/60 transition">
                                        <td class="px-5 py-3 font-bold text-slate-700">
                                            <span class="rounded bg-slate-100 px-2 py-0.5 text-[10px]">{{ $unit['type'] ?? 'Plot' }}</span>
                                        </td>
                                        <td class="px-4 py-3 font-extrabold text-slate-900">{{ $unit['name'] }}</td>
                                        <td class="px-4 py-3 text-slate-600">{{ $unit['dimension'] ?: '—' }}</td>
                                        <td class="px-4 py-3 font-bold">{{ $unit['size'] ? $unit['size'] . ' sq.ft' : '—' }}</td>
                                        <td class="px-4 py-3 text-slate-500">{{ $unit['facing'] ?: 'Open' }}</td>
                                        <td class="px-5 py-3 font-black">{{ $unit['price'] ?: 'On Request' }}</td>
                                        <td class="px-4 py-3">
                                            @php $s = $unit['status'] ?? 'Available'; @endphp
                                            <span class="rounded-full px-2 py-0.5 text-[10px] font-extrabold
                                                {{ $s === 'Available' ? 'bg-emerald-100 text-emerald-800' : ($s === 'Sold Out' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800') }}">
                                                {{ $s }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>
            @endif

            {{-- Amenities --}}
            @if(is_array($colony->amenities) && count($colony->amenities))
                <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h2 class="text-sm font-extrabold text-slate-900 mb-3 flex items-center gap-2">
                        <i class="fas fa-tree text-emerald-500"></i> Amenities & Facilities
                    </h2>
                    <div class="flex flex-wrap gap-2">
                        @foreach($colony->amenities as $am)
                            <span class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-50 border border-emerald-100 px-3 py-1.5 text-[11px] font-bold text-emerald-800">
                                <i class="fas {{ \App\Models\RoomOption::getIcon('colony_amenity', $am) }} text-emerald-600 text-[10px]"></i> {{ $am }}
                            </span>
                        @endforeach
                    </div>
                </section>
            @endif

            {{-- Gallery Thumbnails --}}
            @if(is_array($colony->gallery_images) && count($colony->gallery_images))
                <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h2 class="text-sm font-extrabold text-slate-900 mb-3 flex items-center gap-2">
                        <i class="fas fa-camera text-sky-500"></i> Gallery Photos ({{ count($colony->gallery_images) }})
                    </h2>
                    <div class="grid grid-cols-3 sm:grid-cols-5 gap-2">
                        @foreach($colony->gallery_images as $img)
                            <a href="{{ asset('storage/' . $img) }}" target="_blank"
                               class="h-20 rounded-xl overflow-hidden block border border-slate-200 bg-slate-100 hover:opacity-80 transition">
                                <img src="{{ asset('storage/' . $img) }}" class="w-full h-full object-cover" loading="lazy">
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>

        {{-- Right Column --}}
        <div class="space-y-5">

            {{-- Cover Image --}}
            @if($colony->cover_image)
                <section class="rounded-2xl border border-slate-200 bg-white overflow-hidden shadow-sm">
                    <div class="px-4 py-3 border-b border-slate-100">
                        <p class="text-[10px] font-extrabold uppercase text-slate-400">Cover Image</p>
                    </div>
                    <img src="{{ $colony->cover_image_url }}" alt="{{ $colony->name }}" class="w-full h-52 object-cover">
                </section>
            @endif

            {{-- Master Layout (Naksha) --}}
            @if($colony->master_layout_image)
                <section class="rounded-2xl border border-slate-200 bg-white overflow-hidden shadow-sm">
                    <div class="px-4 py-3 border-b border-slate-100">
                        <p class="text-[10px] font-extrabold uppercase text-slate-400">Master Layout (Naksha)</p>
                    </div>
                    <a href="{{ $colony->master_layout_url }}" target="_blank">
                        <img src="{{ $colony->master_layout_url }}" alt="Naksha" class="w-full max-h-64 object-contain bg-slate-50 p-2 hover:opacity-90 transition">
                    </a>
                </section>
            @endif

            {{-- Developer Logo --}}
            @if($colony->developer_logo)
                <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm flex items-center gap-3">
                    <img src="{{ asset('storage/' . $colony->developer_logo) }}" alt="Developer Logo"
                         class="h-12 w-12 rounded-xl object-contain border border-slate-200 bg-white p-1">
                    <div>
                        <p class="text-[10px] font-extrabold uppercase text-slate-400">Developer Logo</p>
                        <p class="text-xs font-bold text-slate-700">{{ $colony->developer_name ?: 'Developer' }}</p>
                    </div>
                </section>
            @endif

            {{-- Brochure --}}
            @if($colony->brochure_file)
                <a href="{{ $colony->brochure_url }}" target="_blank"
                   class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm flex items-center gap-3 hover:bg-slate-50 transition block">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-rose-50 text-rose-600">
                        <i class="fas fa-file-pdf"></i>
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="text-[10px] font-extrabold uppercase text-slate-400">Brochure PDF</p>
                        <p class="text-xs font-bold text-rose-600 truncate">Download / View Brochure</p>
                    </div>
                    <i class="fas fa-arrow-up-right-from-square text-[10px] text-slate-400"></i>
                </a>
            @endif

            {{-- Recent Enquiries / Leads --}}
            @if($canViewLeads)
            <section class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h2 class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
                        <i class="fas fa-user-tag text-teal-500"></i> Recent Leads
                    </h2>
                    <a href="{{ route('admin.colonies.leads', ['colony' => $colony->id]) }}"
                       class="text-[11px] font-bold text-indigo-600 hover:text-indigo-700">
                        View All <i class="fas fa-arrow-right text-[9px]"></i>
                    </a>
                </div>
                @forelse($enquiries as $enq)
                    <div class="px-5 py-3.5 border-b border-slate-50 last:border-0 text-xs">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p class="font-extrabold text-slate-900 truncate">{{ $enq->name }}</p>
                                <p class="text-slate-500 mt-0.5">
                                    <i class="fas fa-phone text-[9px] mr-1 text-slate-300"></i>{{ $enq->phone }}
                                </p>
                                @if($enq->preferred_unit)
                                    <p class="text-[11px] text-indigo-600 font-bold mt-0.5 truncate">
                                        <i class="fas fa-cube text-[9px] mr-1"></i>{{ $enq->preferred_unit }}
                                    </p>
                                @endif
                            </div>
                            <div class="text-right shrink-0">
                                <span class="rounded-full px-2 py-0.5 text-[10px] font-extrabold
                                    {{ ($enq->status ?? 'new') === 'new' ? 'bg-indigo-100 text-indigo-800' : (($enq->status ?? '') === 'contacted' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800') }}">
                                    {{ ucfirst($enq->status ?? 'new') }}
                                </span>
                                <p class="text-[10px] text-slate-400 mt-1">{{ $enq->created_at?->diffForHumans() }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="px-5 py-10 text-center">
                        <i class="fas fa-inbox text-2xl text-slate-200 block mb-2"></i>
                        <p class="text-xs text-slate-400">No leads received yet.</p>
                    </div>
                @endforelse
            </section>
            @endif

            {{-- Danger Zone --}}
            <section class="rounded-2xl border border-rose-200 bg-rose-50/60 p-5 shadow-sm">
                <h2 class="text-xs font-extrabold uppercase text-rose-800 mb-3 flex items-center gap-2">
                    <i class="fas fa-triangle-exclamation"></i> Danger Zone
                </h2>
                <p class="text-[11px] text-rose-700 mb-3">
                    Archives (soft-deletes) this colony. If properties are attached, it will be marked Inactive instead to keep property data safe.
                </p>
                <form method="POST" action="{{ route('admin.colonies.destroy', $colony) }}"
                      onsubmit="return confirm('Archive colony \'{{ addslashes($colony->name) }}\'? Attached properties will be protected.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="inline-flex items-center gap-2 rounded-xl bg-rose-600 hover:bg-rose-700 px-4 py-2 text-xs font-extrabold text-white shadow-sm transition">
                        <i class="fas fa-trash-can text-[11px]"></i> Delete This Colony
                    </button>
                </form>
            </section>

        </div>

    </div>

</div>
@endsection

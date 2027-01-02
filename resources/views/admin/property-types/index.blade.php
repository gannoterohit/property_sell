@extends('layouts.admin')

@section('title', 'Property Types')

@section('admin-content')
<div class="space-y-5 p-5 lg:p-6">
    <header class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="admin-theme-text text-[10px] font-extrabold uppercase tracking-[.2em]">Property management · Rent Module</p>
            <h1 class="mt-1 text-2xl font-extrabold text-slate-950">Property Types</h1>
            <p class="text-sm text-slate-500">Cleanly organized into Residential (4) and Commercial (4) rental property types. Dynamic subcategories load automatically inside forms.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.property-main-categories.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
                <i class="fas fa-layer-group text-slate-500"></i> Manage Main Categories
            </a>
            <x-admin.data-actions dataset="property-types" importable />
            <x-admin.button variant="primary" icon="fa-plus" :href="route('admin.property-types.create')">Add Property Type</x-admin.button>
        </div>
    </header>

    @include('admin.partials.catalog-tabs', ['active' => 'types'])

    @php
        $groups = [];
        foreach ($groupedSections as $catKey => $cat) {
            $badgeClass = $catKey === 'commercial_space'
                ? 'bg-indigo-50 text-indigo-700 border-indigo-200'
                : 'bg-emerald-50 text-emerald-700 border-emerald-200';
            $groups[] = [
                'title' => $cat['label'],
                'subtitle' => $cat['subtitle'],
                'icon' => $cat['icon'],
                'items' => $cat['types'],
                'badge' => $catKey === 'commercial_space' ? 'Commercial' : 'Residential',
                'badgeClass' => $badgeClass,
            ];
        }
        if ($other->isNotEmpty()) {
            $groups[] = ['title' => 'Other Types', 'subtitle' => 'Additional custom property types', 'icon' => 'fa-layer-group', 'items' => $other, 'badge' => 'Custom', 'badgeClass' => 'bg-slate-100 text-slate-700 border-slate-200'];
        }
    @endphp

    @foreach($groups as $group)
        <section class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-sm">
            <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-lg bg-white border border-slate-200 flex items-center justify-center text-slate-700 text-xs">
                        <i class="fas {{ $group['icon'] }}"></i>
                    </span>
                    <div>
                        <h2 class="text-sm font-extrabold text-slate-900">{{ $group['title'] }} ({{ $group['items']->count() }})</h2>
                        <p class="text-[11px] text-slate-500">{{ $group['subtitle'] }}</p>
                    </div>
                </div>
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider border {{ $group['badgeClass'] }}">
                    {{ $group['badge'] }}
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm min-w-[640px]">
                    <thead class="bg-white border-b border-slate-100">
                        <tr>
                            <th class="text-left px-5 py-3 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Image</th>
                            <th class="text-left px-5 py-3 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Name</th>
                            <th class="text-left px-5 py-3 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Slug</th>
                            <th class="text-left px-5 py-3 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Listings</th>
                            <th class="text-left px-5 py-3 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Status</th>
                            <th class="text-right px-5 py-3 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($group['items'] as $type)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-5 py-3">
                                    @if($type->image_url)
                                        <img src="{{ $type->image_url }}" alt="{{ $type->name }}" class="w-16 h-11 rounded-lg object-cover border border-slate-200 shadow-sm" loading="lazy">
                                    @else
                                        <div class="w-16 h-11 rounded-lg bg-slate-100 border border-dashed border-slate-300 flex items-center justify-center text-slate-400">
                                            <i class="fas fa-image text-sm"></i>
                                        </div>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 font-bold text-slate-900">{{ $type->name }}</td>
                                <td class="px-5 py-3.5"><code class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-xs">{{ $type->slug }}</code></td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-bold {{ $type->rooms_count > 0 ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-500' }}">
                                        {{ $type->rooms_count }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5">
                                    <x-admin.status-toggle :active="$type->status" :action="route('admin.property-types.toggle-status', $type)" :data-label="$type->name" />
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <div class="flex justify-end gap-2">
                                        <x-admin.action-icon variant="edit" :href="route('admin.property-types.edit', $type)" />
                                        @if($type->rooms_count === 0)
                                            <form method="POST" action="{{ route('admin.property-types.destroy', $type) }}" class="admin-confirm" data-confirm-title="Delete {{ $type->name }}?" data-confirm-text="Delete only if this property type is not used by categories or listings." data-confirm-button="Yes, delete">
                                                @csrf
                                                @method('DELETE')
                                                <x-admin.action-icon variant="delete" type="submit" />
                                            </form>
                                        @else
                                            <span class="inline-flex items-center px-2 py-1 rounded-lg bg-slate-100 text-slate-400 text-[10px] font-bold" title="In use by {{ $type->rooms_count }} listing(s) — deactivate instead of deleting">
                                                <i class="fas fa-lock mr-1"></i>In Use
                                            </span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-5 py-8 text-center text-sm text-slate-500">No types in this group.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    @endforeach

    @if($sellOnly->isNotEmpty())
        <section class="bg-slate-50/80 rounded-2xl border border-dashed border-slate-300 overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-200/80 flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-lg bg-white border border-slate-200 flex items-center justify-center text-slate-500 text-xs">
                        <i class="fas fa-vector-square"></i>
                    </span>
                    <div>
                        <h2 class="text-sm font-extrabold text-slate-700">Sell Module Only — Reserved ({{ $sellOnly->count() }})</h2>
                        <p class="text-[11px] text-slate-500">
                            @if($sellEnabled)
                                Sell Module is ON — Plot / Land is active for sale listings.
                            @else
                                Safely preserved for future Sell Module launch. Hidden from Rent forms &amp; public Rent filters while Sell is OFF.
                            @endif
                        </p>
                    </div>
                </div>
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider border {{ $sellEnabled ? 'bg-amber-50 text-amber-800 border-amber-200' : 'bg-slate-200 text-slate-600 border-slate-300' }}">
                    {{ $sellEnabled ? 'Sell ON' : 'Sell OFF · Hidden' }}
                </span>
            </div>
            <div class="px-5 py-3 flex flex-wrap items-center justify-between gap-3 text-sm">
                @foreach($sellOnly as $type)
                    <div class="flex items-center gap-3">
                        <span class="font-bold text-slate-700">{{ $type->name }}</span>
                        <code class="px-2 py-0.5 rounded-md bg-white border border-slate-200 text-slate-500 text-xs">{{ $type->slug }}</code>
                        <span class="text-xs text-slate-500">{{ $type->rooms_count }} listings</span>
                    </div>
                    <div class="flex items-center gap-2">
                        @if($sellEnabled)
                            <x-admin.status-toggle :active="$type->status" :action="route('admin.property-types.toggle-status', $type)" :data-label="$type->name" />
                        @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-white border border-slate-200 text-slate-500 text-[11px] font-bold">
                                <i class="fas fa-lock text-[10px]"></i> Locked while Sell is OFF
                            </span>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection

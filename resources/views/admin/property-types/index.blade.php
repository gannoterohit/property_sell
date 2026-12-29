@extends('layouts.admin')

@section('title', 'Property Types')

@section('admin-content')
<div class="space-y-4 p-5 lg:p-6">
    <header class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="admin-theme-text text-[10px] font-extrabold uppercase tracking-[.2em]">Property management</p>
            <h1 class="mt-1 text-2xl font-extrabold text-slate-950">Property Types</h1>
            <p class="text-sm text-slate-500">Manage rental property classes such as Room, Flat, Shop and Office.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <x-admin.data-actions dataset="property-types" importable />
            <x-admin.button variant="primary" icon="fa-plus" :href="route('admin.property-types.create')">Add Property Type</x-admin.button>
        </div>
    </header>

    <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm min-w-[640px]">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="text-left px-5 py-3.5 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Image</th>
                        <th class="text-left px-5 py-3.5 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Name</th>
                        <th class="text-left px-5 py-3.5 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Slug</th>
                        <th class="text-left px-5 py-3.5 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Status</th>
                        <th class="text-right px-5 py-3.5 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($types as $type)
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
                                <x-admin.status-toggle :active="$type->status" :action="route('admin.property-types.toggle-status', $type)" :data-label="$type->name" />
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="flex justify-end gap-2">
                                    <x-admin.action-icon variant="edit" :href="route('admin.property-types.edit', $type)" />
                                    <form method="POST" action="{{ route('admin.property-types.destroy', $type) }}" class="admin-confirm" data-confirm-title="Delete {{ $type->name }}?" data-confirm-text="Delete only if this property type is not used by categories or listings. Used records should be deactivated." data-confirm-button="Yes, delete">
                                        @csrf
                                        @method('DELETE')
                                        <x-admin.action-icon variant="delete" type="submit" />
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-12 text-center text-sm text-slate-500">No property types found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@extends('layouts.admin')

@section('title', 'Property Categories')

@section('admin-content')
<div class="space-y-4 p-5 lg:p-6">
    <header class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="admin-theme-text text-[10px] font-extrabold uppercase tracking-[.2em]">Property management</p>
            <h1 class="mt-1 text-2xl font-extrabold text-slate-950">Property Categories</h1>
            <p class="text-sm text-slate-500">Manage dynamic category values such as 1BHK, 2BHK, Furnished Office, Road Facing.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <x-admin.data-actions dataset="property-categories" importable />
            <x-admin.button variant="primary" icon="fa-plus" :href="route('admin.property-categories.create')">Add Category</x-admin.button>
        </div>
    </header>

    <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm min-w-[720px]">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="text-left px-5 py-3.5 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Property Type</th>
                        <th class="text-left px-5 py-3.5 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Name</th>
                        <th class="text-left px-5 py-3.5 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Slug</th>
                        <th class="text-left px-5 py-3.5 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Status</th>
                        <th class="text-right px-5 py-3.5 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($categories as $category)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-5 py-3.5"><span class="inline-flex rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-700">{{ $category->propertyType?->name ?? '—' }}</span></td>
                            <td class="px-5 py-3.5 font-bold text-slate-900">{{ $category->name }}</td>
                            <td class="px-5 py-3.5"><code class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-xs">{{ $category->slug }}</code></td>
                            <td class="px-5 py-3.5">
                                <x-admin.status-toggle :active="$category->status" :action="route('admin.property-categories.toggle-status', $category)" :data-label="$category->name" />
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="flex justify-end gap-2">
                                    <x-admin.action-icon variant="edit" :href="route('admin.property-categories.edit', $category)" />
                                    <form method="POST" action="{{ route('admin.property-categories.destroy', $category) }}" class="admin-confirm" data-confirm-title="Delete {{ $category->name }}?" data-confirm-text="Delete only if this category is not used by any listing. Used records should be deactivated." data-confirm-button="Yes, delete">
                                        @csrf
                                        @method('DELETE')
                                        <x-admin.action-icon variant="delete" type="submit" />
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-12 text-center text-sm text-slate-500">No property categories found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

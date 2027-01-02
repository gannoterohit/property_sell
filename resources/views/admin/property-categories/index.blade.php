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

    @include('admin.partials.catalog-tabs', ['active' => 'categories'])

    <form method="GET" action="{{ route('admin.property-categories.index') }}" class="bg-white rounded-2xl border border-slate-200/80 p-3.5 shadow-xs flex flex-wrap items-center gap-3">
        <div class="flex-1 min-w-[200px]">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search category name or slug..." class="w-full h-10 rounded-xl border border-slate-200 px-3.5 text-sm focus:border-slate-400 focus:outline-none">
        </div>
        <div class="w-full sm:w-52">
            <select name="property_type_id" class="w-full h-10 rounded-xl border border-slate-200 px-3 text-sm bg-white focus:border-slate-400 focus:outline-none" onchange="this.form.submit()">
                <option value="">All Property Types</option>
                @foreach($propertyTypes as $pt)
                    <option value="{{ $pt->id }}" @selected((string) request('property_type_id') === (string) $pt->id)>{{ $pt->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="h-10 px-4 rounded-xl bg-slate-900 text-white text-xs font-bold hover:bg-slate-800 transition cursor-pointer">Filter</button>
        @if(request()->filled('search') || request()->filled('property_type_id'))
            <a href="{{ route('admin.property-categories.index') }}" class="h-10 px-3.5 rounded-xl border border-slate-200 text-slate-600 text-xs font-bold inline-flex items-center hover:bg-slate-50 transition">Reset</a>
        @endif
    </form>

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
        @if($categories->hasPages())
            <div class="px-5 py-3.5 border-t border-slate-100 bg-slate-50/50">
                {{ $categories->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

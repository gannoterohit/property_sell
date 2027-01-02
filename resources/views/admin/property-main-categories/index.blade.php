@extends('layouts.admin')

@section('title', 'Main Property Categories')

@section('admin-content')
<div class="space-y-5 p-5 lg:p-6">
    <header class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="admin-theme-text text-[10px] font-extrabold uppercase tracking-[.2em]">Dynamic Grouping</p>
            <h1 class="mt-1 text-2xl font-extrabold text-slate-950">Main Property Categories</h1>
            <p class="text-sm text-slate-500">Manage the top-level cards shown to Owners &amp; Admins (e.g. Individual Accommodation, Complete Property, Commercial Space).</p>
        </div>
        <a href="{{ route('admin.property-types.index') }}" class="px-4 py-2 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
            <i class="fas fa-arrow-left mr-1.5"></i>Back to Property Types
        </a>
    </header>

    @include('admin.partials.catalog-tabs', ['active' => 'main'])

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">
            <ul class="list-disc pl-4 space-y-1">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    {{-- Add New Main Category --}}
    <form method="POST" action="{{ route('admin.property-main-categories.store') }}" class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
        @csrf
        <h2 class="text-sm font-extrabold text-slate-900 mb-3"><i class="fas fa-plus-circle mr-1.5 text-slate-500"></i>Add Main Category</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <input type="text" name="label" value="{{ old('label') }}" placeholder="Label (e.g. Co-Living Spaces)" class="rounded-xl border border-slate-200 px-3 py-2 text-sm" required>
            <input type="text" name="subtitle" value="{{ old('subtitle') }}" placeholder="Short subtitle (optional)" class="rounded-xl border border-slate-200 px-3 py-2 text-sm">
            <input type="text" name="icon" value="{{ old('icon', 'fa-house') }}" placeholder="Icon (e.g. fa-bed)" class="rounded-xl border border-slate-200 px-3 py-2 text-sm">
            <select name="group_type" class="rounded-xl border border-slate-200 px-3 py-2 text-sm bg-white">
                <option value="residential">Residential</option>
                <option value="commercial">Commercial</option>
                <option value="land">Land / Plot</option>
            </select>
            <div class="flex gap-2">
                <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" placeholder="Order" class="w-20 rounded-xl border border-slate-200 px-2.5 py-2 text-sm">
                <button type="submit" class="flex-1 rounded-xl bg-slate-900 text-white text-xs font-bold hover:bg-slate-800 transition cursor-pointer">Add</button>
            </div>
        </div>
    </form>

    {{-- Existing Main Categories --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm min-w-[760px]">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="text-left px-4 py-3 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Order</th>
                        <th class="text-left px-4 py-3 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Icon / Key</th>
                        <th class="text-left px-4 py-3 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Label &amp; Subtitle</th>
                        <th class="text-left px-4 py-3 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Group</th>
                        <th class="text-left px-4 py-3 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Types</th>
                        <th class="text-left px-4 py-3 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Status</th>
                        <th class="text-right px-4 py-3 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($categories as $cat)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3">
                                <input form="edit-cat-{{ $cat->id }}" type="number" name="sort_order" value="{{ $cat->sort_order }}" min="0" class="w-16 rounded-lg border border-slate-200 px-2 py-1 text-xs">
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="w-7 h-7 rounded-lg bg-amber-50 border border-amber-200 flex items-center justify-center text-amber-700 text-xs">
                                        <i class="fas {{ $cat->icon }}"></i>
                                    </span>
                                    <input form="edit-cat-{{ $cat->id }}" type="text" name="icon" value="{{ $cat->icon }}" class="w-28 rounded-lg border border-slate-200 px-2 py-1 text-xs">
                                </div>
                                <code class="text-[10px] text-slate-500">{{ $cat->key }}</code>
                            </td>
                            <td class="px-4 py-3 space-y-1">
                                <input form="edit-cat-{{ $cat->id }}" type="text" name="label" value="{{ $cat->label }}" class="w-full rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-bold" required>
                                <input form="edit-cat-{{ $cat->id }}" type="text" name="subtitle" value="{{ $cat->subtitle }}" class="w-full rounded-lg border border-slate-200 px-2.5 py-1 text-[11px] text-slate-600" placeholder="Subtitle">
                            </td>
                            <td class="px-4 py-3">
                                <select form="edit-cat-{{ $cat->id }}" name="group_type" class="rounded-lg border border-slate-200 px-2 py-1 text-xs bg-white">
                                    <option value="residential" @selected($cat->group_type === 'residential')>Residential</option>
                                    <option value="commercial" @selected($cat->group_type === 'commercial')>Commercial</option>
                                    <option value="land" @selected($cat->group_type === 'land')>Land</option>
                                </select>
                                <input form="edit-cat-{{ $cat->id }}" type="hidden" name="is_active" value="{{ $cat->is_active ? 1 : 0 }}">
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex px-2 py-0.5 rounded-md text-xs font-bold bg-slate-100 text-slate-700">{{ $cat->property_types_count }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold {{ $cat->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">
                                    {{ $cat->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex justify-end gap-1.5">
                                    <form id="edit-cat-{{ $cat->id }}" method="POST" action="{{ route('admin.property-main-categories.update', $cat) }}">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-slate-900 text-white text-[11px] font-bold hover:bg-slate-800 cursor-pointer">Save</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.property-main-categories.toggle-status', $cat) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-2 py-1.5 rounded-lg border border-slate-200 bg-white text-[11px] font-bold text-slate-600 hover:bg-slate-50 cursor-pointer" title="Toggle status">
                                            <i class="fas {{ $cat->is_active ? 'fa-eye-slash' : 'fa-eye' }}"></i>
                                        </button>
                                    </form>
                                    @if($cat->property_types_count === 0)
                                        <form method="POST" action="{{ route('admin.property-main-categories.destroy', $cat) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2 py-1.5 rounded-lg border border-rose-200 bg-rose-50 text-rose-600 text-[11px] font-bold hover:bg-rose-100 cursor-pointer" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

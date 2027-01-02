@extends('layouts.admin')

@section('title', 'Create Property Type')

@section('admin-content')
<div class="max-w-2xl mx-auto bg-white rounded-2xl border border-slate-200 p-5">
    <h2 class="text-xl font-bold text-slate-900">Create Property Type</h2>
    @if($errors->any())
        <div class="mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">
            <ul class="list-disc pl-4 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('admin.property-types.store') }}" method="POST" enctype="multipart/form-data" class="mt-4 space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Name</label>
            <input type="text" name="name" value="{{ old('name') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2" required>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Slug</label>
            <input type="text" name="slug" value="{{ old('slug') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2" required>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Image (Optional)</label>
            <div class="flex items-start gap-4">
                <div id="imagePreviewWrap" class="hidden shrink-0">
                    <img id="imagePreview" src="" alt="Preview" class="w-28 h-20 rounded-xl object-cover border border-slate-200 shadow-sm">
                </div>
                <div class="flex-1">
                    <input type="file" name="image" accept="image/jpeg,image/png,image/webp" onchange="previewPropertyTypeImage(this)" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-slate-700 hover:file:bg-slate-200">
                    <p class="mt-1 text-[11px] text-slate-400">JPG, PNG, or WEBP up to 4 MB. Recommended: 1200×800 landscape.</p>
                </div>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Category Group</label>
                <select name="group_type" class="w-full rounded-xl border border-slate-300 px-3 py-2" required>
                    <option value="residential" @selected(old('group_type', 'residential') === 'residential')>Residential</option>
                    <option value="commercial" @selected(old('group_type') === 'commercial')>Commercial</option>
                    <option value="land" @selected(old('group_type') === 'land')>Land / Plot</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Module Scope</label>
                <select name="module_scope" class="w-full rounded-xl border border-slate-300 px-3 py-2" required>
                    <option value="rent" @selected(old('module_scope', 'rent') === 'rent')>Rent Only</option>
                    <option value="both" @selected(old('module_scope') === 'both')>Both (Rent &amp; Sell)</option>
                    <option value="sell" @selected(old('module_scope') === 'sell')>Sell Only</option>
                </select>
            </div>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Main Category Card (Owner &amp; Admin Grouping)</label>
            <select name="main_category" class="w-full rounded-xl border border-slate-300 px-3 py-2">
                <option value="">-- None (Sell Only / Unassigned) --</option>
                @foreach(($mainCategories ?? []) as $mc)
                    <option value="{{ $mc->key }}" @selected(old('main_category') === $mc->key)>{{ $mc->label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Status</label>
            <select name="status" class="w-full rounded-xl border border-slate-300 px-3 py-2">
                <option value="1" @selected(old('status', '1') == '1')>Active</option>
                <option value="0" @selected(old('status') == '0')>Inactive</option>
            </select>
        </div>
        <div class="flex justify-end gap-2">
            <a href="{{ route('admin.property-types.index') }}" class="px-4 py-2 rounded-xl bg-slate-100 text-xs font-bold">Cancel</a>
            <button type="submit" class="px-4 py-2 rounded-xl admin-theme-bg text-xs font-bold text-white">Save</button>
        </div>
    </form>
</div>
<script>
function previewPropertyTypeImage(input) {
    const wrap = document.getElementById('imagePreviewWrap');
    const img = document.getElementById('imagePreview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function (e) {
            img.src = e.target.result;
            wrap.classList.remove('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection

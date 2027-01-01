@extends(Auth::user()->role === 'owner' ? 'layouts.owner' : (Auth::user()->role === 'broker' ? 'layouts.agent' : (Auth::user()->role === 'user' ? 'layouts.customer' : 'layouts.public')))
@section('title', 'Submit a Complaint')
@php $role = Auth::user()->role; $isOwner = $role === 'owner'; $isBroker = $role === 'broker'; $isCustomer = $role === 'user'; $contentSection = $isOwner ? 'owner-content' : ($isBroker ? 'broker-content' : ($isCustomer ? 'customer-content' : 'content')); @endphp
@push('styles')
<link rel="stylesheet" href="{{ asset('css/owner-dashboard.css') }}?v={{ filemtime(public_path('css/owner-dashboard.css')) }}">
<style>
.complaint-create-header {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 20px;
    padding: 18px 22px;
    background: #ffffff;
    border: 1px solid var(--border-subtle, #e4ddd0);
    border-left: 4px solid var(--accent-gold, #d4af6a);
    border-radius: 14px;
    box-shadow: 0 2px 12px rgba(var(--dark-primary-rgb, 15, 29, 50), 0.04);
}
.complaint-create-card {
    background: #ffffff;
    border: 1px solid var(--border-subtle, #e4ddd0);
    border-radius: 14px;
    box-shadow: 0 2px 14px rgba(var(--dark-primary-rgb, 15, 29, 50), 0.04);
}
.complaint-field {
    width: 100%;
    border-radius: 10px;
    border: 1px solid var(--border-subtle, #e4ddd0);
    background: var(--bg-primary, #f6f3ec);
    color: var(--dark-primary, #0f1d32);
    padding: 10px 13px;
    font-size: 0.875rem;
    outline: none;
    transition: border-color 0.16s ease, background-color 0.16s ease, box-shadow 0.16s ease;
}
.complaint-field:focus {
    background: #ffffff;
    border-color: var(--accent-gold, #d4af6a);
    box-shadow: 0 0 0 3px rgba(var(--accent-gold-rgb, 212, 175, 106), 0.18);
}
.complaint-submit-btn {
    background: var(--dark-primary, #0f1d32);
    color: var(--accent-gold, #d4af6a);
    border: 1px solid var(--dark-primary, #0f1d32);
    transition: background-color 0.16s ease, color 0.16s ease, transform 0.16s ease;
}
.complaint-submit-btn:hover {
    background: var(--accent-gold, #d4af6a);
    border-color: var(--accent-gold, #d4af6a);
    color: var(--dark-primary, #0f1d32);
    transform: translateY(-1px);
}
.complaint-file::file-selector-button {
    margin-right: 12px;
    padding: 6px 12px;
    border-radius: 8px;
    border: 0;
    background: var(--dark-primary, #0f1d32);
    color: var(--accent-gold, #d4af6a);
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
}
</style>
@endpush
@section($contentSection)
@php $user = Auth::user(); @endphp
<div class="owner-dashboard-content w-full px-4 sm:px-5 lg:px-6" style="padding-top:1.75rem;padding-bottom:3.5rem">
    <div class="complaint-create-header">
        <div>
            <p class="text-[10px] uppercase tracking-[.16em] font-extrabold mb-1" style="color: var(--accent-gold, #D4AF6A);">
                <i class="fas fa-shield-halved mr-1"></i> Support Desk
            </p>
            <h1 class="text-xl font-black" style="color: var(--dark-primary, #0F1D32);">Submit a Complaint</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Share clear details and evidence so our team can investigate promptly.</p>
        </div>
        <a href="{{ route('complaints.index') }}" class="inline-flex items-center gap-1.5 rounded-xl border px-3.5 py-2 text-xs font-bold transition"
           style="background: var(--bg-primary, #F6F3EC); border-color: var(--border-subtle, #E4DDD0); color: var(--dark-primary, #0F1D32);">
            <i class="fas fa-arrow-left text-[10px]"></i> Back to list
        </a>
    </div>

    @if($errors->any())
        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <ul class="list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('complaints.store') }}" method="POST" enctype="multipart/form-data"
          class="complaint-create-card space-y-5 p-5 md:p-6">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="mb-2 block text-xs font-extrabold uppercase tracking-wider text-slate-600">Category *</label>
                <select name="category" required class="complaint-field">
                    @foreach(\App\Models\Complaint::CATEGORIES as $key => $label)
                        <option value="{{ $key }}" @selected(old('category', request('category')) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-2 block text-xs font-extrabold uppercase tracking-wider text-slate-600">Related property <span class="text-slate-400 font-normal normal-case">(optional)</span></label>
                <input type="number" name="room_id" value="{{ old('room_id', $room?->id) }}"
                       class="complaint-field"
                       placeholder="Property ID">
                @if($room)<p class="mt-1.5 text-xs text-slate-500 font-medium">Selected: {{ $room->title }} (#{{ $room->id }})</p>@endif
            </div>
        </div>

        <div>
            <label class="mb-2 block text-xs font-extrabold uppercase tracking-wider text-slate-600">Subject *</label>
            <input name="subject" value="{{ old('subject', request('subject', $room ? 'Report for listing #' . $room->id . ' (' . \Illuminate\Support\Str::limit($room->title, 40) . ')' : '')) }}" maxlength="255" required
                   class="complaint-field"
                   placeholder="Short summary of the issue">
        </div>

        <div>
            <label class="mb-2 block text-xs font-extrabold uppercase tracking-wider text-slate-600">Details *</label>
            <textarea name="description" rows="6" minlength="20" required
                      class="complaint-field resize-none"
                      placeholder="What happened, when, and what resolution do you expect?">{{ old('description') }}</textarea>
        </div>

        <div>
            <label class="mb-2 block text-xs font-extrabold uppercase tracking-wider text-slate-600">Evidence <span class="text-slate-400 font-normal normal-case">(optional)</span></label>
            <input type="file" name="evidence" accept=".jpg,.jpeg,.png,.webp,.pdf"
                   class="complaint-field complaint-file p-2.5">
            <p class="mt-1.5 text-xs text-slate-500">JPG, PNG, WebP or PDF — max 5 MB.</p>
        </div>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-3 border-t" style="border-color: var(--border-subtle, #E4DDD0);">
            <button type="submit" class="complaint-submit-btn rounded-xl px-6 py-2.5 text-sm font-bold cursor-pointer">
                <i class="fas fa-paper-plane mr-1.5 text-xs"></i> Submit Complaint
            </button>
            <a href="{{ route('complaints.index') }}" class="rounded-xl border px-5 py-2.5 text-center text-sm font-bold transition"
               style="border-color: var(--border-subtle, #E4DDD0); color: var(--dark-primary, #0F1D32); background: var(--bg-primary, #F6F3EC);">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection

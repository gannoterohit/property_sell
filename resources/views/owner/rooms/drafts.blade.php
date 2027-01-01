@extends('layouts.owner')

@section('title', 'My Drafts')

@section('owner-content')
<style>
.owner-drafts-head{
    border:1px solid var(--border-subtle, #e2e8f0);
    border-left:4px solid var(--accent-gold, #d4af6a);
    background:#fff;
    border-radius:16px;
}
.owner-drafts-eyebrow{
    color:var(--accent-gold, #d4af6a);
}
.owner-drafts-btn{
    background:var(--dark-primary, #0f1d32);
    color:#fff;
    border:1px solid var(--dark-primary, #0f1d32);
}
.owner-drafts-btn:hover{
    opacity:.92;
}
.owner-drafts-btn-gold{
    background:var(--accent-gold, #d4af6a);
    color:var(--dark-primary, #0f1d32);
}
.owner-drafts-btn-gold:hover{
    filter:brightness(0.96);
}
.owner-draft-icon{
    background:var(--dark-primary, #0f1d32);
    color:var(--accent-gold, #d4af6a);
}
.owner-draft-progress{
    background:linear-gradient(90deg, var(--dark-primary, #0f1d32), var(--accent-gold, #d4af6a));
}
.owner-draft-continue{
    background:rgba(15, 29, 50, .06);
    color:var(--dark-primary, #0f1d32);
    border:1px solid var(--border-subtle, #e2e8f0);
}
.owner-draft-continue:hover{
    background:var(--dark-primary, #0f1d32);
    color:#fff;
    border-color:var(--dark-primary, #0f1d32);
}
</style>

<div class="w-full px-4 sm:px-5 lg:px-6 py-5 sm:py-6 space-y-5">
    <div class="owner-drafts-head flex flex-wrap items-center justify-between gap-4 px-5 py-4 shadow-sm">
        <div>
            <p class="owner-drafts-eyebrow text-[11px] font-black uppercase tracking-[0.14em] flex items-center gap-1.5">
                <i class="fas fa-folder-open text-[10px]"></i> Draft Listings
            </p>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight mt-0.5">My Drafts</h1>
            <p class="text-sm text-slate-500 mt-1">{{ \App\Models\Setting::areNewListingsEnabled() ? 'Pick up where you left off on your unfinished property listings.' : 'Your drafts remain saved; new submissions are currently paused by Admin.' }}</p>
        </div>
        @if(\App\Models\Setting::areNewListingsEnabled())
            <a href="{{ route('owner.rooms.create') }}" class="owner-drafts-btn inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-extrabold transition shadow-sm whitespace-nowrap">
                <i class="fas fa-plus text-[11px]"></i> New Property
            </a>
        @endif
    </div>

    @if($drafts->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-10 sm:p-14 text-center shadow-sm">
            <div class="w-16 h-16 mx-auto mb-4 rounded-2xl flex items-center justify-center" style="background: rgba(212,175,106,.16); color: var(--accent-gold, #d4af6a);">
                <i class="fas fa-folder-open text-2xl"></i>
            </div>
            <h3 class="text-lg font-extrabold text-slate-900 mb-1">No drafts saved yet</h3>
            <p class="text-sm text-slate-500 max-w-md mx-auto mb-5">{{ \App\Models\Setting::areNewListingsEnabled() ? "Start a new property listing and we'll save your progress automatically." : 'New property submissions are currently paused.' }}</p>
            @if(\App\Models\Setting::areNewListingsEnabled())
                <a href="{{ route('owner.rooms.create') }}" class="owner-drafts-btn-gold inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-black transition shadow-sm">
                    <i class="fas fa-plus text-[11px]"></i> Create Property
                </a>
            @endif
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($drafts as $draft)
                <div class="bg-white rounded-2xl border border-slate-200 p-5 hover:shadow-md transition group">
                    <div class="flex items-start justify-between mb-3">
                        <div class="owner-draft-icon w-10 h-10 rounded-xl flex items-center justify-center shrink-0">
                            <i class="fas fa-home text-sm"></i>
                        </div>
                        <button type="button" class="text-slate-300 hover:text-rose-600 transition delete-draft p-1" data-id="{{ $draft->id }}" data-url="{{ route('owner.rooms.drafts.destroy', $draft->id) }}" title="Delete draft">
                            <i class="fas fa-trash text-xs"></i>
                        </button>
                    </div>

                    <h3 class="font-extrabold text-slate-900 truncate mb-1">{{ $draft->displayTitle() }}</h3>
                    <p class="text-xs text-slate-500 mb-3">
                        {{ \App\Models\RoomDraft::STEP_NAMES[$draft->step] ?? 'Step ' . $draft->step }}
                        • {{ count($draft->photos ?? []) }} photo{{ count($draft->photos ?? []) === 1 ? '' : 's' }}
                    </p>

                    <div class="w-full bg-slate-100 rounded-full h-1.5 mb-3 overflow-hidden">
                        <div class="owner-draft-progress h-full rounded-full transition-all" style="width: {{ $draft->progressPercent() }}%"></div>
                    </div>
                    <p class="text-[11px] text-slate-400 mb-4">
                        <i class="fas fa-clock mr-1"></i> Saved {{ $draft->last_saved_at?->diffForHumans() ?? 'recently' }}
                        @if($draft->isExpired())
                            <span class="text-rose-600 font-bold ml-1">• EXPIRED</span>
                        @endif
                    </p>

                    @if(\App\Models\Setting::areNewListingsEnabled())
                        <a href="{{ route('owner.rooms.create') }}?draft={{ $draft->id }}" class="owner-draft-continue block w-full text-center px-3 py-2.5 rounded-xl text-xs font-extrabold transition">
                            <i class="fas fa-pen mr-1"></i> Continue Editing
                        </a>
                    @endif
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $drafts->links() }}
        </div>
    @endif
</div>

<script>
document.querySelectorAll('.delete-draft').forEach(btn => {
    btn.addEventListener('click', async () => {
        if (!confirm('Delete this draft? This cannot be undone.')) return;
        const url = btn.dataset.url;
        try {
            const res = await fetch(url, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            });
            const json = await res.json();
            if (json.success) {
                btn.closest('.group').remove();
                window.toastr && toastr.success('Draft deleted');
            }
        } catch (e) {
            window.toastr && toastr.error('Could not delete draft');
        }
    });
});
</script>
@endsection

@extends(Auth::user()->role === 'owner' ? 'layouts.owner' : (Auth::user()->role === 'broker' ? 'layouts.agent' : (Auth::user()->role === 'user' ? 'layouts.customer' : 'layouts.public')))
@section('title', 'My Complaints')
@php
    $role = Auth::user()->role;
    $isBroker = $role === 'broker';
    $contentSection = $role === 'owner' ? 'owner-content' : ($isBroker ? 'broker-content' : ($role === 'user' ? 'customer-content' : 'content'));
@endphp

@push('styles')
<link rel="stylesheet" href="{{ asset('css/owner-dashboard.css') }}?v={{ filemtime(public_path('css/owner-dashboard.css')) }}">
<style>
.complaints-wrap { padding-top: 1.75rem; padding-bottom: 3.5rem; }
.complaints-header {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    margin-bottom: 20px;
    padding: 18px 22px;
    background: #ffffff;
    border: 1px solid var(--border-subtle, #e4ddd0);
    border-left: 4px solid var(--accent-gold, #d4af6a);
    border-radius: 14px;
    box-shadow: 0 2px 12px rgba(var(--dark-primary-rgb, 15, 29, 50), 0.04);
}
.complaints-cta-btn {
    background: var(--dark-primary, #0f1d32);
    color: var(--accent-gold, #d4af6a);
    border: 1px solid var(--dark-primary, #0f1d32);
    transition: background-color 0.16s ease, color 0.16s ease, transform 0.16s ease;
}
.complaints-cta-btn:hover {
    background: var(--accent-gold, #d4af6a);
    border-color: var(--accent-gold, #d4af6a);
    color: var(--dark-primary, #0f1d32);
    transform: translateY(-1px);
}
.complaints-panel {
    border-color: var(--border-subtle, #e4ddd0) !important;
    box-shadow: 0 2px 12px rgba(var(--dark-primary-rgb, 15, 29, 50), 0.04) !important;
}
.complaints-panel thead tr {
    background: var(--bg-primary, #f6f3ec) !important;
}
.complaints-panel thead th {
    color: var(--dark-primary, #0f1d32) !important;
    border-bottom: 1px solid var(--border-subtle, #e4ddd0) !important;
}
.complaints-panel tbody tr:hover {
    background: rgba(var(--accent-gold-rgb, 212, 175, 106), 0.06) !important;
}
.complaints-ticket {
    color: var(--dark-primary, #0f1d32);
    font-weight: 800;
}
.complaints-ticket:hover {
    color: var(--accent-gold, #d4af6a);
}
.status-open      { background: var(--bg-primary, #f6f3ec); color: var(--dark-primary, #0f1d32); border: 1px solid rgba(var(--accent-gold-rgb, 212, 175, 106), 0.55); }
.status-pending   { background: #fbf4e6; color: #7c5617; border: 1px solid #ead6ac; }
.status-resolved  { background: #edf5f0; color: #215c3e; border: 1px solid #cfe3d7; }
.status-closed    { background: #f4f5f7; color: #475569; border: 1px solid #e2e5ea; }
.status-rejected  { background: #fdf2f2; color: #a43838; border: 1px solid #eed1d1; }
@media (max-width: 640px) {
    .complaints-wrap { padding-top: 1.25rem; padding-bottom: 2.5rem; }
    .complaints-header { padding: 15px 16px; }
}
</style>
@endpush

@section($contentSection)
@php $user = Auth::user(); @endphp
<div class="owner-dashboard-content w-full px-4 sm:px-5 lg:px-6 complaints-wrap">

    {{-- Executive Page Header --}}
    <div class="complaints-header">
        <div>
            <p class="text-[10px] uppercase tracking-[.16em] font-extrabold mb-1" style="color: var(--accent-gold, #D4AF6A);">
                <i class="fas fa-shield-halved mr-1"></i> Support Desk
            </p>
            <h1 class="text-xl font-black leading-tight" style="color: var(--dark-primary, #0F1D32);">My Complaints</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Track submitted reports, ticket statuses, and support team responses.</p>
        </div>
        <a href="{{ route('complaints.create') }}"
           class="complaints-cta-btn inline-flex items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-xs sm:text-sm font-bold flex-shrink-0 w-full sm:w-auto">
            <i class="fas fa-plus text-xs"></i> New Complaint
        </a>
    </div>

    {{-- Table Panel --}}
    <div class="owner-dashboard-panel complaints-panel rounded-2xl border bg-white overflow-hidden">

        {{-- Desktop --}}
        <div class="hidden sm:block overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr>
                        <th>Ticket</th>
                        <th>Complaint</th>
                        <th>Property</th>
                        <th>Status</th>
                        <th>Updated</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($complaints as $complaint)
                        @php
                            $statusClass = match($complaint->status) {
                                'open'     => 'status-open',
                                'pending'  => 'status-pending',
                                'resolved' => 'status-resolved',
                                'closed'   => 'status-closed',
                                default    => 'status-rejected',
                            };
                        @endphp
                        <tr onclick="location.href='{{ route('complaints.show', $complaint) }}'" style="cursor:pointer">
                            <td>
                                <a class="complaints-ticket hover:underline"
                                   href="{{ route('complaints.show', $complaint) }}">
                                    {{ $complaint->ticket_number }}
                                </a>
                            </td>
                            <td>
                                <p class="font-semibold" style="color: var(--dark-primary, #0F1D32);">{{ $complaint->subject }}</p>
                                <p class="text-xs text-slate-500 mt-0.5">{{ \App\Models\Complaint::CATEGORIES[$complaint->category] ?? $complaint->category }}</p>
                            </td>
                            <td>
                                <span class="text-slate-600">{{ $complaint->room?->title ?? 'General' }}</span>
                            </td>
                            <td>
                                <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-[11px] font-bold {{ $statusClass }}">
                                    <span class="w-1.5 h-1.5 rounded-full opacity-80 bg-current"></span>
                                    {{ \App\Models\Complaint::STATUSES[$complaint->status] ?? ucfirst($complaint->status) }}
                                </span>
                            </td>
                            <td class="text-slate-500 whitespace-nowrap">{{ $complaint->updated_at->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="py-16 px-6 text-center">
                                    <span class="inline-flex h-14 w-14 items-center justify-center rounded-2xl text-2xl mb-4"
                                          style="background: var(--bg-primary, #F6F3EC); border: 1px solid var(--border-subtle, #E4DDD0); color: var(--accent-gold, #D4AF6A);">
                                        <i class="fas fa-shield-halved"></i>
                                    </span>
                                    <p class="font-bold text-base" style="color: var(--dark-primary, #0F1D32);">No complaints submitted</p>
                                    <p class="text-xs text-slate-500 mt-1">Facing an issue with a listing or service? Submit a support ticket.</p>
                                    <a href="{{ route('complaints.create') }}"
                                       class="complaints-cta-btn mt-5 inline-flex items-center gap-2 rounded-xl px-5 py-2.5 text-xs font-bold">
                                        <i class="fas fa-plus text-xs"></i> Submit Complaint
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile cards --}}
        <div class="sm:hidden divide-y" style="border-color: var(--border-subtle, #E4DDD0);">
            @forelse($complaints as $complaint)
                @php
                    $statusClass = match($complaint->status) {
                        'open'     => 'status-open',
                        'pending'  => 'status-pending',
                        'resolved' => 'status-resolved',
                        'closed'   => 'status-closed',
                        default    => 'status-rejected',
                    };
                @endphp
                <a href="{{ route('complaints.show', $complaint) }}" class="block p-4 transition" style="border-color: var(--border-subtle, #E4DDD0);">
                    <div class="flex items-start justify-between gap-3 mb-2">
                        <div class="min-w-0">
                            <p class="complaints-ticket text-xs">{{ $complaint->ticket_number }}</p>
                            <p class="font-bold text-sm truncate mt-0.5" style="color: var(--dark-primary, #0F1D32);">{{ $complaint->subject }}</p>
                        </div>
                        <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-[10px] font-bold flex-shrink-0 {{ $statusClass }}">
                            {{ \App\Models\Complaint::STATUSES[$complaint->status] ?? ucfirst($complaint->status) }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between gap-2 text-xs text-slate-500">
                        <span class="truncate">{{ $complaint->room?->title ?? 'General complaint' }}</span>
                        <span class="shrink-0">{{ $complaint->updated_at->diffForHumans() }}</span>
                    </div>
                </a>
            @empty
                <div class="p-12 text-center">
                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl text-xl mb-3"
                          style="background: var(--bg-primary, #F6F3EC); border: 1px solid var(--border-subtle, #E4DDD0); color: var(--accent-gold, #D4AF6A);">
                        <i class="fas fa-shield-halved"></i>
                    </span>
                    <p class="font-bold text-sm" style="color: var(--dark-primary, #0F1D32);">No complaints submitted</p>
                    <p class="text-xs text-slate-500 mt-1 mb-4">Need help with a listing or service?</p>
                    <a href="{{ route('complaints.create') }}"
                       class="complaints-cta-btn inline-flex items-center gap-2 rounded-xl px-4 py-2 text-xs font-bold">
                        <i class="fas fa-plus text-xs"></i> Submit Complaint
                    </a>
                </div>
            @endforelse
        </div>

        @if($complaints->hasPages())
            <div class="px-5 py-4 border-t" style="border-color: var(--border-subtle, #E4DDD0);">{{ $complaints->links() }}</div>
        @endif
    </div>
</div>
@endsection

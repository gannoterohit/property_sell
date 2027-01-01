@extends('layouts.owner')

@section('title', 'Property Enquiries - ' . \App\Models\Setting::get('website_name', 'ApnaNest'))

@section('owner-content')
        <div class="w-full px-4 sm:px-5 lg:px-6 py-5 sm:py-6">
            <section class="enquiry-stats">
                @foreach([
                    ['Total leads', $stats['total'], 'fa-address-card', 'enquiry-icon-navy'],
                    ['Received today', $stats['today'], 'fa-calendar-day', 'enquiry-icon-gold'],
                    ['Properties with leads', $stats['rooms'], 'fa-house-circle-check', 'enquiry-icon-navy'],
                ] as [$label,$value,$icon,$tone])
                    <article><div><p>{{ $label }}</p><strong>{{ number_format($value) }}</strong></div><span class="{{ $tone }}"><i class="fas {{ $icon }}"></i></span></article>
                @endforeach
            </section>

            <section class="mt-5 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4"><div><h2 class="text-sm font-extrabold text-slate-950">Property enquiry activity</h2><p class="mt-1 text-xs text-slate-500">{{ $enquiries->total() }} lead or contact unlock {{ Str::plural('event', $enquiries->total()) }}</p></div><span class="rounded-full px-3 py-1 text-[10px] font-bold" style="background: rgba(15,29,50,.06); color: var(--dark-primary, #0f1d32);">Page {{ $enquiries->currentPage() }}</span></div>

                <div class="divide-y divide-slate-100">
                    @forelse($enquiries as $enquiry)
                        @php
                            $room = $enquiry->room;
                            $seeker = $enquiry->user;
                            $seekerName = $seeker?->name ?? $enquiry->guest_name ?? 'Property seeker';
                            $seekerPhone = $seeker?->phone ?? $enquiry->guest_phone;
                            $seekerEmail = $seeker?->email ?? $enquiry->guest_email;
                            $gateway = ucfirst(str_replace('_', ' ', $enquiry->payment?->gateway ?? 'free'));
                            $statusLabel = $room?->status === 'booked' ? 'Rented' : ucfirst($room?->status ?? 'Removed');
                        @endphp
                        <article class="enquiry-row">
                             <a href="{{ $room ? route('owner.rooms.show', $room) : '#' }}" class="enquiry-room-image">
                                 @if($room)<img src="{{ $room->photo_url }}" alt="{{ $room->title }}" width="400" height="300" loading="lazy" onerror="this.src='{{ asset('assets/images/default-room.svg') }}'">@else<i class="fas fa-house-circle-xmark"></i>@endif
                            </a>
                            <div class="min-w-0">
                                <span class="inline-flex items-center gap-1 rounded px-1.5 py-0.5 text-[9px] font-extrabold uppercase tracking-wider {{ $enquiry->isSiteVisit() ? 'bg-amber-50 text-amber-800 border border-amber-200' : ($enquiry->isOffer() ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'border border-slate-200 bg-slate-50 text-slate-700') }}">
                                    {{ $enquiry->typeLabel() }}
                                </span>
                                <h3 class="mt-1 truncate text-sm font-extrabold text-slate-900">{{ $room?->title ?? 'Deleted property' }}</h3>
                                <p class="mt-0.5 truncate text-xs text-slate-500"><i class="fas fa-location-dot mr-1 text-rose-400"></i>{{ $room?->city ?: 'Location unavailable' }}</p>
                                @if($enquiry->isSiteVisit() && $enquiry->preferred_date)
                                    <p class="mt-1 text-[11px] font-bold text-amber-800"><i class="fa-solid fa-calendar mr-1"></i>Visit: {{ $enquiry->preferred_date->format('d M Y') }} ({{ $enquiry->preferred_time_slot ?: 'Anytime' }})</p>
                                @elseif($enquiry->isOffer())
                                    <p class="mt-1 text-[11px] font-bold text-emerald-800"><i class="fa-solid fa-tag mr-1"></i>Offer: ₹{{ number_format($enquiry->offer_amount) }}</p>
                                @endif
                                @if($enquiry->message)
                                    <p class="mt-1 text-[11px] text-slate-600 italic">"{{ Str::limit($enquiry->message, 80) }}"</p>
                                @endif
                            </div>
                            <div class="enquiry-seeker">
                                <span>{{ strtoupper(substr($seekerName, 0, 1)) }}</span>
                                <div>
                                    <small>Property seeker</small>
                                    <strong>{{ $seekerName }}</strong>
                                    @if($seekerPhone)
                                        <a href="tel:{{ $seekerPhone }}" class="text-[11px] font-bold hover:underline" style="color: var(--dark-primary, #0f1d32);"><i class="fa-solid fa-phone text-[9px] mr-1"></i>{{ $seekerPhone }}</a>
                                    @endif
                                    @if($seekerEmail)
                                        <a href="mailto:{{ $seekerEmail }}" class="block text-[11px] font-bold hover:underline" style="color: var(--dark-primary, #0f1d32);">{{ $seekerEmail }}</a>
                                    @endif
                                </div>
                            </div>
                            <div>
                                <small class="enquiry-label">Type / Method</small>
                                <p class="mt-1 text-xs font-bold text-slate-700">{{ $enquiry->unlocked ? $gateway : ($enquiry->need_home_loan ? 'Loan Assistance' : 'Lead Form') }}</p>
                            </div>
                            <div>
                                <small class="enquiry-label">Date & time</small>
                                <p class="mt-1 text-xs font-bold text-slate-700">{{ ($enquiry->unlocked_at ?? $enquiry->created_at)->format('d M Y') }}</p>
                                <p class="text-[10px] text-slate-400">{{ ($enquiry->unlocked_at ?? $enquiry->created_at)->format('h:i A') }}</p>
                            </div>
                            <div class="flex items-center justify-end gap-2">
                                <span class="rounded-full px-2.5 py-1 text-[9px] font-extrabold {{ $room?->status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">{{ $statusLabel }}</span>
                                @if($room)<a href="{{ route('owner.rooms.show',$room) }}" class="flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 hover:bg-slate-50" style="color: var(--dark-primary, #0f1d32);" title="View property"><i class="fas fa-arrow-right text-xs"></i></a>@endif
                            </div>
                        </article>
                    @empty
                        <div class="px-6 py-16 text-center"><span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl text-xl" style="background: rgba(212,175,106,.16); color: var(--accent-gold, #d4af6a);"><i class="fas fa-address-card"></i></span><h3 class="mt-4 text-base font-extrabold text-slate-900">No enquiries yet</h3><p class="mx-auto mt-2 max-w-md text-sm text-slate-500">New property enquiries and contact unlocks will appear here.</p><a href="{{ route('owner.rooms') }}" class="mt-5 inline-flex rounded-xl px-5 py-3 text-xs font-bold text-white" style="background: var(--dark-primary, #0f1d32);">Review my listings</a></div>
                    @endforelse
                </div>

                @if($enquiries->hasPages())<div class="border-t border-slate-100 p-4">{{ $enquiries->links() }}</div>@endif
            </section>
        </div>

<style>
.enquiry-stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}.enquiry-stats article{display:flex;align-items:center;justify-content:space-between;min-height:92px;padding:17px;border:1px solid var(--border-subtle,#e2e8f0);border-radius:15px;background:#fff}.enquiry-stats p{color:#64748b;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.04em}.enquiry-stats strong{display:block;margin-top:5px;color:#0f172a;font-size:23px}.enquiry-stats span{display:grid;place-items:center;width:42px;height:42px;border-radius:12px}.enquiry-icon-navy{background:var(--dark-primary,#0f1d32);color:var(--accent-gold,#d4af6a)}.enquiry-icon-gold{background:rgba(212,175,106,.18);color:var(--dark-primary,#0f1d32)}.enquiry-row{display:grid;grid-template-columns:68px minmax(170px,1.4fr) minmax(145px,.8fr) 110px 120px 120px;gap:14px;align-items:center;padding:14px 18px}.enquiry-row:hover{background:#f8fafc}.enquiry-room-image{display:grid;place-items:center;width:68px;height:58px;overflow:hidden;border-radius:10px;background:#f1f5f9;color:#94a3b8}.enquiry-room-image img{width:100%;height:100%;object-fit:cover}.enquiry-seeker{display:flex;align-items:center;gap:9px;min-width:0}.enquiry-seeker>span{display:grid;place-items:center;width:34px;height:34px;flex:none;border-radius:10px;background:var(--dark-primary,#0f1d32);color:var(--accent-gold,#d4af6a);font-size:10px;font-weight:900}.enquiry-seeker div{display:grid;min-width:0}.enquiry-seeker small,.enquiry-label{color:#94a3b8;font-size:8px;font-weight:800;text-transform:uppercase}.enquiry-seeker strong{overflow:hidden;color:#334155;font-size:11px;text-overflow:ellipsis;white-space:nowrap}@media(max-width:1100px){.enquiry-row{grid-template-columns:68px minmax(0,1fr) 150px 120px}.enquiry-row>div:nth-child(4),.enquiry-row>div:nth-child(5){display:none}}@media(max-width:700px){.enquiry-stats{grid-template-columns:1fr}.enquiry-row{grid-template-columns:58px minmax(0,1fr) auto;padding:12px}.enquiry-room-image{width:58px;height:54px}.enquiry-seeker{grid-column:2}.enquiry-row>div:nth-child(4),.enquiry-row>div:nth-child(5){display:none}.enquiry-row>div:last-child{grid-column:3;grid-row:1/3}.enquiry-row>div:last-child>span{display:none}}
</style>
@endsection

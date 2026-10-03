@php
    $relatedRooms = $relatedRooms ?? collect();
    $isSell = $room->isForSell();
    $currentPrice = $isSell ? (float)($room->price ?? 0) : (float)($room->rent ?? 0);
    $typeLabel = $room->roomTypeLabel() !== 'N/A' ? $room->roomTypeLabel() : ($room->propertyType?->name ?? 'Properties');
    $capBudget = $isSell ? ($currentPrice * 1.2) : (ceil(($currentPrice * 1.25) / 500) * 500);
@endphp

@if(!request()->routeIs('admin.*') && $relatedRooms->isNotEmpty())
<section class="related-room-section border-t border-slate-200/90 pt-8 pb-4">
    <div class="related-room-container">
        <div class="related-room-head flex flex-wrap items-end justify-between gap-3 mb-6">
            <div>
                <span class="related-tag inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wider bg-emerald-50 text-emerald-800 border border-emerald-200">
                    <i class="fas fa-bullseye text-xs"></i> Budget Recommendations
                </span>
                <h2 class="text-xl sm:text-2xl font-black text-slate-900 mt-2">
                    @if($isSell)
                        Similar Properties for Sale in {{ $room->city }} Around ₹{{ $room->displayPrice() }}
                    @else
                        Similar {{ $typeLabel }} in {{ $room->city }} Under ₹{{ number_format($capBudget) }}
                    @endif
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">
                    Hand-picked verified {{ $isSell ? 'sale options' : 'rentals' }} in {{ $room->city }} matching your budget range (±25%).
                </p>
            </div>
            <a href="{{ route('rooms.index', ['city' => $room->city, 'purpose' => $room->purpose ?? 'rent']) }}" class="related-view-all inline-flex items-center gap-1.5 text-xs font-bold text-emerald-700 hover:text-emerald-800 transition">
                <span>View all in {{ $room->city }}</span>
                <i class="fas fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4.5">
            @foreach($relatedRooms as $relatedRoom)
            @php
                $relPrice = $relatedRoom->isForSell() ? (float)($relatedRoom->price ?? 0) : (float)($relatedRoom->rent ?? 0);
                $diff = $relPrice - $currentPrice;
            @endphp
            <div class="group bg-white rounded-2xl border border-slate-200/90 hover:border-emerald-300 shadow-xs hover:shadow-xl transition-all duration-300 overflow-hidden flex flex-col h-full hover:-translate-y-1">
                {{-- Image & Badges --}}
                <a href="{{ route('rooms.show', $relatedRoom->slug ?: $relatedRoom->id) }}" class="relative block overflow-hidden bg-slate-100 aspect-[16/10]">
                    <img src="{{ $relatedRoom->photo_url }}"
                         alt="{{ $relatedRoom->title }} in {{ $relatedRoom->city }}"
                         width="400"
                         height="260"
                         class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                         loading="lazy"
                         onerror="this.onerror=null; this.src='{{ asset('assets/images/default-room.svg') }}'">
                    
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-60 group-hover:opacity-40 transition-opacity"></div>

                    {{-- Top Left Badges --}}
                    <div class="absolute top-2.5 left-2.5 flex flex-wrap items-center gap-1 z-10">
                        @if($relatedRoom->isForSell())
                            <span class="inline-flex items-center gap-1 bg-violet-600 text-white text-[10px] font-black uppercase tracking-wider px-2.5 py-0.5 rounded-lg shadow-sm">
                                For Sale
                            </span>
                        @endif
                        @if($relatedRoom->is_featured)
                            <span class="inline-flex items-center gap-1 bg-amber-500 text-white text-[10px] font-black uppercase tracking-wider px-2 py-0.5 rounded-lg shadow-sm">
                                <i class="fas fa-star text-[9px]"></i> Featured
                            </span>
                        @endif
                        @if($relatedRoom->listing_type === 'broker')
                            <span class="inline-flex items-center bg-slate-900/80 text-white text-[10px] font-bold px-2 py-0.5 rounded-lg backdrop-blur-xs">
                                Agent
                            </span>
                        @else
                            <span class="inline-flex items-center bg-emerald-600 text-white text-[10px] font-bold px-2 py-0.5 rounded-lg shadow-sm">
                                Zero Brokerage
                            </span>
                        @endif
                    </div>

                    {{-- Price Tag Overlay --}}
                    <div class="absolute bottom-2.5 left-2.5 z-10">
                        <span class="inline-block rounded-lg bg-slate-900/90 backdrop-blur-xs px-2.5 py-1 text-xs font-black text-white shadow-sm">
                            @if($relatedRoom->isForSell())
                                <span class="text-violet-300">{{ $relatedRoom->displayPrice() }}</span>
                            @else
                                ₹{{ number_format((float)$relatedRoom->rent) }}<span class="text-[10px] font-normal text-slate-300">/mo</span>
                            @endif
                        </span>
                    </div>

                    {{-- Budget Comparison Pill --}}
                    <div class="absolute bottom-2.5 right-2.5 z-10">
                        @if(!$isSell && $currentPrice > 0)
                            @if($diff <= -500)
                                <span class="inline-flex items-center gap-0.5 text-[10px] font-black text-emerald-300 bg-emerald-950/80 backdrop-blur-xs px-2 py-0.5 rounded-md border border-emerald-400/30">
                                    <i class="fas fa-arrow-down text-[8px]"></i> ₹{{ number_format(abs($diff)) }} less
                                </span>
                            @elseif($diff >= 500)
                                <span class="inline-flex items-center gap-0.5 text-[10px] font-black text-amber-200 bg-slate-900/80 backdrop-blur-xs px-2 py-0.5 rounded-md border border-white/20">
                                    <i class="fas fa-arrow-up text-[8px]"></i> ₹{{ number_format($diff) }}
                                </span>
                            @else
                                <span class="inline-flex items-center gap-0.5 text-[10px] font-black text-indigo-200 bg-indigo-950/80 backdrop-blur-xs px-2 py-0.5 rounded-md border border-indigo-400/30">
                                    <i class="fas fa-check text-[8px]"></i> Match
                                </span>
                            @endif
                        @endif
                    </div>
                </a>

                {{-- Content --}}
                <div class="p-3.5 flex flex-col flex-1 justify-between">
                    <div>
                        <div class="flex items-center justify-between text-[11px] text-slate-500 mb-1">
                            <span class="font-extrabold text-emerald-700 uppercase tracking-wider">
                                {{ $relatedRoom->roomTypeLabel() !== 'N/A' ? $relatedRoom->roomTypeLabel() : ($relatedRoom->propertyType?->name ?? 'Room') }}
                            </span>
                            <span class="text-[11px] text-slate-500 flex items-center gap-1">
                                <i class="fas fa-location-dot text-slate-400 text-[10px]"></i>
                                <span class="truncate max-w-[120px]">{{ $relatedRoom->city }}</span>
                            </span>
                        </div>

                        <h3 class="font-bold text-slate-900 text-xs leading-snug line-clamp-1 group-hover:text-emerald-700 transition" title="{{ $relatedRoom->title }}">
                            <a href="{{ route('rooms.show', $relatedRoom->slug ?: $relatedRoom->id) }}">
                                {{ $relatedRoom->title }}
                            </a>
                        </h3>

                        <div class="flex items-center gap-3 mt-2 text-[11px] text-slate-500">
                            @if($relatedRoom->furnishingTypeLabel() && $relatedRoom->furnishingTypeLabel() !== 'N/A')
                                <span class="flex items-center gap-1"><i class="fas fa-couch text-slate-400 text-[10px]"></i>{{ $relatedRoom->furnishingTypeLabel() }}</span>
                            @endif
                            @if($relatedRoom->area_sqft)
                                <span class="flex items-center gap-1"><i class="fas fa-ruler-combined text-slate-400 text-[10px]"></i>{{ number_format((float)$relatedRoom->area_sqft) }} sqft</span>
                            @endif
                        </div>
                    </div>

                    <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-[11px] text-slate-400 font-medium truncate">
                            {{ $relatedRoom->address ? \Illuminate\Support\Str::limit($relatedRoom->address, 20) : $relatedRoom->city }}
                        </span>
                        <a href="{{ route('rooms.show', $relatedRoom->slug ?: $relatedRoom->id) }}"
                           class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white text-xs font-bold transition">
                            <span>View</span>
                            <i class="fas fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

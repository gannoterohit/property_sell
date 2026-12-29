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
                <span class="related-tag inline-flex items-center gap-1.5 px-3 py-1 rounded-none text-[10.5px] font-extrabold uppercase tracking-wider" style="background:#14181F;color:#C8A45D;">
                    <i class="fas fa-bullseye text-xs"></i> Budget Recommendations
                </span>
                <h2 class="text-xl sm:text-2xl font-black mt-2.5" style="color:#14181F;">
                    @if($isSell)
                        Similar Properties for Sale in {{ $room->city }} Around ₹{{ $room->displayPrice() }}
                    @else
                        Similar {{ $typeLabel }} in {{ $room->city }} Under ₹{{ number_format($capBudget) }}
                    @endif
                </h2>
                <p class="text-xs sm:text-sm mt-1" style="color:#5A626E;">
                    Hand-picked verified {{ $isSell ? 'sale options' : 'rentals' }} in {{ $room->city }} matching your budget range (±25%).
                </p>
            </div>
            <a href="{{ route('rooms.index', ['city' => $room->city, 'purpose' => $room->purpose ?? 'rent']) }}" class="related-view-all inline-flex items-center gap-1.5 text-xs font-extrabold uppercase tracking-wider no-underline pb-1" style="color:#14181F;border-bottom:2px solid #C8A45D;">
                <span>View all in {{ $room->city }}</span>
                <i class="fas fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($relatedRooms as $relatedRoom)
            @php
                $relPrice = $relatedRoom->isForSell() ? (float)($relatedRoom->price ?? 0) : (float)($relatedRoom->rent ?? 0);
                $diff = $relPrice - $currentPrice;
            @endphp
            <div class="group bg-white rounded-none border border-[#E6E2D8] hover:border-[#C8A45D] transition-all duration-300 overflow-hidden flex flex-col h-full">
                {{-- Image & Badges --}}
                <a href="{{ route('rooms.show', $relatedRoom->slug ?: $relatedRoom->id) }}" class="relative block overflow-hidden bg-[#FAF9F6] aspect-[16/10] no-underline">
                    <img src="{{ $relatedRoom->photo_url }}"
                         alt="{{ $relatedRoom->title }} in {{ $relatedRoom->city }}"
                         width="400"
                         height="260"
                         class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                         loading="lazy"
                         onerror="this.onerror=null; this.src='{{ asset('assets/images/default-room.svg') }}'">
                    
                    <div class="absolute inset-0 bg-gradient-to-t from-black/55 via-transparent to-transparent"></div>

                    {{-- Top Left Badges --}}
                    <div class="absolute top-2.5 left-2.5 flex flex-wrap items-center gap-1.5 z-10">
                        @if($relatedRoom->isForSell())
                            <span class="inline-flex items-center px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wider rounded-none" style="background:#14181F;color:#FAF9F6;">
                                For Sale
                            </span>
                        @endif
                        @if($relatedRoom->is_featured)
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wider rounded-none" style="background:#C8A45D;color:#14181F;">
                                <i class="fas fa-star text-[9px]"></i> Featured
                            </span>
                        @endif
                        @if($relatedRoom->listing_type === 'broker')
                            <span class="inline-flex items-center px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider rounded-none" style="background:#14181F;color:#FAF9F6;">
                                Agent
                            </span>
                        @else
                            <span class="inline-flex items-center px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider rounded-none" style="background:#14181F;color:#FAF9F6;">
                                Zero Brokerage
                            </span>
                        @endif
                    </div>

                    {{-- Price Tag Overlay --}}
                    <div class="absolute bottom-2.5 left-2.5 z-10">
                        <span class="inline-block rounded-none px-2.5 py-1 text-xs font-black" style="background:#14181F;color:#FAF9F6;">
                            @if($relatedRoom->isForSell())
                                <span style="color:#C8A45D;">{{ $relatedRoom->displayPrice() }}</span>
                            @else
                                ₹{{ number_format((float)$relatedRoom->rent) }}<span class="text-[10px] font-normal" style="color:rgba(250,249,246,0.75);">/mo</span>
                            @endif
                        </span>
                    </div>

                    {{-- Budget Comparison Pill --}}
                    <div class="absolute bottom-2.5 right-2.5 z-10">
                        @if(!$isSell && $currentPrice > 0)
                            @if($diff <= -500)
                                <span class="inline-flex items-center gap-1 text-[10px] font-extrabold px-2 py-0.5 rounded-none" style="background:#14181F;color:#C8A45D;">
                                    <i class="fas fa-arrow-down text-[8px]"></i> ₹{{ number_format(abs($diff)) }} less
                                </span>
                            @elseif($diff >= 500)
                                <span class="inline-flex items-center gap-1 text-[10px] font-extrabold px-2 py-0.5 rounded-none" style="background:#14181F;color:#FAF9F6;">
                                    <i class="fas fa-arrow-up text-[8px]"></i> ₹{{ number_format($diff) }}
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 text-[10px] font-extrabold px-2 py-0.5 rounded-none" style="background:#C8A45D;color:#14181F;">
                                    <i class="fas fa-check text-[8px]"></i> Match
                                </span>
                            @endif
                        @endif
                    </div>
                </a>

                {{-- Content --}}
                <div class="p-4 flex flex-col flex-1 justify-between">
                    <div>
                        <div class="flex items-center justify-between text-[11px] mb-1.5" style="color:#5A626E;">
                            <span class="font-extrabold uppercase tracking-wider" style="color:#C8A45D;">
                                {{ $relatedRoom->roomTypeLabel() !== 'N/A' ? $relatedRoom->roomTypeLabel() : ($relatedRoom->propertyType?->name ?? 'Room') }}
                            </span>
                            <span class="text-[11px] flex items-center gap-1">
                                <i class="fas fa-location-dot text-[10px]" style="color:#C8A45D;"></i>
                                <span class="truncate max-w-[120px]">{{ $relatedRoom->city }}</span>
                            </span>
                        </div>

                        <h3 class="font-bold text-sm leading-snug line-clamp-1" style="color:#14181F;" title="{{ $relatedRoom->title }}">
                            <a href="{{ route('rooms.show', $relatedRoom->slug ?: $relatedRoom->id) }}" class="no-underline hover:underline" style="color:#14181F;text-decoration:none;">
                                {{ $relatedRoom->title }}
                            </a>
                        </h3>

                        <div class="flex items-center gap-3 mt-2 text-[11px]" style="color:#5A626E;">
                            @if($relatedRoom->furnishingTypeLabel() && $relatedRoom->furnishingTypeLabel() !== 'N/A')
                                <span class="flex items-center gap-1"><i class="fas fa-couch text-[10px]" style="color:#C8A45D;"></i>{{ $relatedRoom->furnishingTypeLabel() }}</span>
                            @endif
                            @if($relatedRoom->area_sqft)
                                <span class="flex items-center gap-1"><i class="fas fa-ruler-combined text-[10px]" style="color:#C8A45D;"></i>{{ number_format((float)$relatedRoom->area_sqft) }} sqft</span>
                            @endif
                        </div>
                    </div>

                    <div class="mt-3 pt-2.5 border-t border-[#E6E2D8] flex items-center justify-between">
                        <span class="text-[11px] font-medium truncate" style="color:#5A626E;">
                            {{ $relatedRoom->address ? \Illuminate\Support\Str::limit($relatedRoom->address, 20) : $relatedRoom->city }}
                        </span>
                        <a href="{{ route('rooms.show', $relatedRoom->slug ?: $relatedRoom->id) }}"
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-none text-[11px] font-bold uppercase tracking-wider transition no-underline"
                           style="background:#14181F;color:#FAF9F6;">
                            <span>View</span>
                            <i class="fas fa-arrow-right text-[9px]"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

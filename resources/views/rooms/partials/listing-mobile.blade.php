
<!-- Mobile Layout (Split: Slider + List) -->
<div class="md:hidden">
    <!-- Section Title -->
    <div class="px-4 pt-4 pb-2 flex items-center justify-between">
        <h2 class="text-base font-black text-slate-900 tracking-tight flex items-center gap-1.5">
            <i class="fas fa-fire text-amber-500 text-sm"></i> Featured Picks
        </h2>
        <span class="text-[11px] font-bold text-slate-400">Top Verified</span>
    </div>

    <!-- 1. Horizontal Scroll Section (Top 5 Rooms) -->
    <div class="flex overflow-x-auto gap-3.5 px-4 pb-4 snap-x snap-mandatory hide-scrollbar mb-2" style="-webkit-overflow-scrolling: touch; scroll-behavior: smooth;">
        @foreach($rooms->take(5) as $room)
            <div class="min-w-[240px] w-[240px] bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-md border border-slate-200/80 snap-center relative active:scale-[0.98] transition-all flex flex-col">
                <a href="{{ route('rooms.show', $room) }}" class="block relative aspect-[16/11] bg-slate-100 overflow-hidden">
                    @php
                        $photoUrl = $room->photo_url ?? asset('assets/images/placeholder.jpg');
                        if (str_contains($photoUrl, 'unsplash.com')) {
                            $baseUrl = strtok($photoUrl, '?');
                            $tinyUrl = $baseUrl . '?w=300&h=200&fm=webp&q=75&fit=crop';
                        } else {
                            $tinyUrl = $photoUrl;
                        }
                    @endphp
                    <img src="{{ $tinyUrl }}" 
                         class="w-full h-full object-cover"
                         alt="{{ $room->title }}"
                         width="240" height="165"
                         loading="{{ $loop->first ? 'eager' : 'lazy' }}"
                         fetchpriority="{{ $loop->first ? 'high' : 'auto' }}"
                         decoding="async"
                         onerror="this.onerror=null; this.src='https://placehold.co/240x165?text=Room';">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-transparent to-transparent"></div>

                    <!-- Badges -->
                    <div class="absolute top-2.5 left-2.5 flex items-center gap-1 z-10">
                        @if($room->isForSell())
                            <span class="inline-flex items-center gap-1 bg-white/95 backdrop-blur-md text-violet-800 text-[10px] font-black uppercase tracking-wider px-2 py-0.5 rounded-full shadow-sm">
                                <span class="w-1.5 h-1.5 rounded-full bg-violet-600"></span> Sale
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 bg-white/95 backdrop-blur-md text-emerald-800 text-[10px] font-black uppercase tracking-wider px-2 py-0.5 rounded-full shadow-sm">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Rent
                            </span>
                        @endif
                        @if($room->is_featured)
                            <span class="inline-flex items-center gap-0.5 bg-gradient-to-r from-amber-500 to-orange-500 text-white text-[9px] font-black uppercase px-1.5 py-0.5 rounded-full shadow-sm">
                                <i class="fas fa-star text-[7px]"></i>
                            </span>
                        @endif
                    </div>

                    <!-- Bottom Price on Image -->
                    <div class="absolute bottom-2 left-2.5 text-white z-10">
                        <p class="text-base font-black tracking-tight leading-none drop-shadow-sm">
                            {{ $room->isForSell() ? $room->displayPrice() : '₹' . number_format($room->rent) . '/mo' }}
                        </p>
                    </div>
                </a>

                <div class="p-3 flex flex-col flex-1">
                    <div class="flex items-center gap-1 text-[10px] font-bold text-slate-400 mb-1">
                        <span class="text-indigo-600">{{ $room->roomTypeLabel() ?: 'Property' }}</span>
                        @if($room->colony)
                            <span>•</span>
                            <span class="text-amber-700 truncate max-w-[100px]">{{ $room->colony->name }}</span>
                        @endif
                    </div>
                    <h3 class="font-extrabold text-slate-800 text-xs line-clamp-1 hover:text-emerald-600 transition-colors">
                        <a href="{{ route('rooms.show', $room) }}">{{ $room->title }}</a>
                    </h3>
                    <p class="text-[11px] text-slate-500 truncate mt-1 flex items-center gap-1">
                        <i class="fas fa-location-dot text-rose-500 text-[10px] shrink-0"></i>
                        <span class="truncate">{{ $room->landmarks[0] ?? ($room->address ?? $room->city) }}</span>
                    </p>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Mobile Colonies & Townships Spotlight Banner -->
    @if(isset($colonies) && $colonies->count() > 0)
        <div class="px-4 py-2 my-1">
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-slate-900 via-emerald-950 to-slate-900 p-4 text-white shadow-md border border-emerald-900/40">
                <div class="flex items-center justify-between mb-1.5">
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 text-[10px] font-extrabold border border-emerald-400/30">
                        <i class="fas fa-city text-[9px]"></i> Societies & Plots
                    </span>
                    <a href="{{ route('colonies.index', ['city' => $displayCity]) }}" class="text-[11px] font-bold text-emerald-400 hover:text-emerald-300 flex items-center gap-1">
                        <span>All ({{ $colonies->count() }})</span>
                        <i class="fas fa-arrow-right text-[9px]"></i>
                    </a>
                </div>
                <h4 class="text-sm font-black text-white leading-snug">Gated Townships & Colonies in {{ $displayCity ?? 'City' }}</h4>
                <p class="text-[11px] text-slate-300 mt-0.5 line-clamp-1">Explore layout naksha, plots & direct colonizer prices.</p>
            </div>
        </div>
    @endif

    <!-- Section Title -->
    <div class="px-4 pt-3 pb-2 flex items-center justify-between">
        <h2 class="text-base font-black text-slate-900 tracking-tight">All Properties</h2>
        <p class="text-xs font-bold text-emerald-600">{{ $rooms->total() }} available</p>
    </div>



        <!-- 2. Vertical List (Remaining Rooms) -->
        <div id="mobile-room-list" class="px-3 pb-24">
            @foreach($rooms->skip(5) as $room)
                @include('partials.mobile-room-card', ['room' => $room])
            @endforeach
        </div>

        <!-- Infinite Scroll Loader -->
        <div id="infinite-loader" class="px-3 pb-24 {{ $rooms->hasMorePages() ? '' : 'hidden' }}">
            @include('rooms.partials.skeleton')
        </div>
    </div>


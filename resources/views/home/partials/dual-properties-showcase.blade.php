<section class="market-section py-10">
    <div class="market-wrap">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            
            <!-- Left Column: Popular Properties for Rent -->
            <div class="space-y-4">
                <div class="flex items-center justify-between border-b border-slate-200/80 pb-3">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-blue-600 text-white flex items-center justify-center font-bold text-sm shadow-md shadow-blue-500/20">
                            <i class="fas fa-key"></i>
                        </span>
                        <div>
                            <h2 class="text-lg font-black text-slate-900">Featured Properties For Rent</h2>
                            <p class="text-xs text-slate-500">Verified rooms, flats &amp; PGs @if($displayCity)in {{ $displayCity }}@endif</p>
                        </div>
                    </div>
                    <a href="{{ route('rooms.index', ['purpose' => 'rent']) }}" class="text-xs font-extrabold text-blue-600 hover:text-blue-700 transition flex items-center gap-1 bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-lg">
                        View All <i class="fas fa-arrow-right text-[10px]"></i>
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @forelse($rentRooms as $room)
                        @php
                            $roomImg = $room->cover_image ?: 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=500&q=80';
                        @endphp
                        <a href="{{ route('rooms.show', $room->slug ?: $room->id) }}" class="mini-prop-card group bg-white border border-slate-200/90 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                            <div class="relative h-36 overflow-hidden bg-slate-100">
                                <img src="{{ $roomImg }}" alt="{{ $room->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                <div class="absolute top-2.5 left-2.5 flex items-center gap-1.5">
                                    <span class="bg-blue-600 text-white text-[9px] font-black px-2.5 py-0.5 rounded-md uppercase tracking-wider shadow">
                                        RENT
                                    </span>
                                    <span class="bg-emerald-600 text-white text-[9px] font-extrabold px-2 py-0.5 rounded-md shadow flex items-center gap-1">
                                        <i class="fas fa-check text-[8px]"></i> Verified
                                    </span>
                                </div>
                                <span class="absolute bottom-2.5 left-2.5 bg-slate-900/90 text-white text-xs font-black px-3 py-1 rounded-lg backdrop-blur-md shadow">
                                    ₹{{ number_format($room->rent ?: 8500) }}<span class="text-[10px] font-normal text-slate-300">/mo</span>
                                </span>
                            </div>
                            <div class="p-3.5">
                                <h3 class="font-extrabold text-xs text-slate-900 line-clamp-1 group-hover:text-blue-600 transition">{{ $room->title }}</h3>
                                <p class="text-[11px] text-slate-500 mt-1.5 flex items-center gap-1 truncate">
                                    <i class="fas fa-location-dot text-indigo-500 text-[10px]"></i>
                                    <span>{{ $room->locality ?: $room->city }}</span>
                                </p>
                            </div>
                        </a>
                    @empty
                        <div class="col-span-2 p-8 text-center text-xs text-slate-400 border border-dashed rounded-2xl bg-slate-50/50">No rental properties listed yet.</div>
                    @endforelse
                </div>
            </div>

            <!-- Right Column: Popular Properties for Sale -->
            <div class="space-y-4">
                <div class="flex items-center justify-between border-b border-slate-200/80 pb-3">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-purple-600 text-white flex items-center justify-center font-bold text-sm shadow-md shadow-purple-500/20">
                            <i class="fas fa-tag"></i>
                        </span>
                        <div>
                            <h2 class="text-lg font-black text-slate-900">Properties For Sale (Buy)</h2>
                            <p class="text-xs text-slate-500">Houses, flats &amp; plot options @if($displayCity)in {{ $displayCity }}@endif</p>
                        </div>
                    </div>
                    <a href="{{ route('rooms.index', ['purpose' => 'sell']) }}" class="text-xs font-extrabold text-purple-600 hover:text-purple-700 transition flex items-center gap-1 bg-purple-50 hover:bg-purple-100 px-3 py-1.5 rounded-lg">
                        View All <i class="fas fa-arrow-right text-[10px]"></i>
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @forelse($sellRooms as $room)
                        @php
                            $roomImg = $room->cover_image ?: 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=500&q=80';
                        @endphp
                        <a href="{{ route('rooms.show', $room->slug ?: $room->id) }}" class="mini-prop-card group bg-white border border-slate-200/90 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                            <div class="relative h-36 overflow-hidden bg-slate-100">
                                <img src="{{ $roomImg }}" alt="{{ $room->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                <div class="absolute top-2.5 left-2.5 flex items-center gap-1.5">
                                    <span class="bg-purple-600 text-white text-[9px] font-black px-2.5 py-0.5 rounded-md uppercase tracking-wider shadow">
                                        BUY
                                    </span>
                                    <span class="bg-amber-500 text-slate-950 text-[9px] font-black px-2 py-0.5 rounded-md shadow flex items-center gap-1">
                                        <i class="fas fa-star text-[8px]"></i> HOT
                                    </span>
                                </div>
                                <span class="absolute bottom-2.5 left-2.5 bg-slate-900/90 text-white text-xs font-black px-3 py-1 rounded-lg backdrop-blur-md shadow">
                                    @if(($room->price ?: 4500000) >= 10000000)
                                        ₹{{ round(($room->price ?: 4500000) / 10000000, 2) }} Cr
                                    @elseif(($room->price ?: 4500000) >= 100000)
                                        ₹{{ round(($room->price ?: 4500000) / 100000, 2) }} Lakh
                                    @else
                                        ₹{{ number_format($room->price ?: $room->rent) }}
                                    @endif
                                </span>
                            </div>
                            <div class="p-3.5">
                                <h3 class="font-extrabold text-xs text-slate-900 line-clamp-1 group-hover:text-purple-600 transition">{{ $room->title }}</h3>
                                <p class="text-[11px] text-slate-500 mt-1.5 flex items-center gap-1 truncate">
                                    <i class="fas fa-location-dot text-purple-500 text-[10px]"></i>
                                    <span>{{ $room->locality ?: $room->city }}</span>
                                </p>
                            </div>
                        </a>
                    @empty
                        <div class="col-span-2 p-8 text-center text-xs text-slate-400 border border-dashed rounded-2xl bg-slate-50/50">No properties for sale listed yet.</div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</section>


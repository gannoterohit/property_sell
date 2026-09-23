<section class="market-section py-10">
    <div class="market-wrap">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            
            <!-- Left Column: Popular Properties for Rent -->
            <div class="space-y-4">
                <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                    <div class="flex items-center gap-2">
                        <span class="w-8 h-8 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-sm">
                            <i class="fas fa-key"></i>
                        </span>
                        <div>
                            <h2 class="text-lg font-black text-slate-900">Properties For Rent</h2>
                            <p class="text-xs text-slate-500">Verified rooms, flats &amp; PGs for rent</p>
                        </div>
                    </div>
                    <a href="{{ route('rooms.index', ['purpose' => 'rent']) }}" class="text-xs font-extrabold text-blue-600 hover:text-blue-700 transition flex items-center gap-1">
                        View All <i class="fas fa-arrow-right text-[10px]"></i>
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @forelse($rentRooms as $room)
                        @php
                            $roomImg = $room->cover_image ?: 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=500&q=80';
                        @endphp
                        <a href="{{ route('rooms.show', $room->slug ?: $room->id) }}" class="mini-prop-card group bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition">
                            <div class="relative h-32 overflow-hidden bg-slate-100">
                                <img src="{{ $roomImg }}" alt="{{ $room->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                <span class="absolute top-2 left-2 bg-blue-600 text-white text-[9px] font-black px-2 py-0.5 rounded shadow">
                                    RENT
                                </span>
                                <span class="absolute bottom-2 left-2 bg-slate-900/90 text-white text-xs font-black px-2.5 py-0.5 rounded backdrop-blur">
                                    ₹{{ number_format($room->rent ?: 8500) }}/mo
                                </span>
                            </div>
                            <div class="p-3">
                                <h3 class="font-extrabold text-xs text-slate-900 line-clamp-1 group-hover:text-blue-600 transition">{{ $room->title }}</h3>
                                <p class="text-[11px] text-slate-500 mt-1 truncate"><i class="fas fa-location-dot text-slate-400 mr-1"></i>{{ $room->locality ?: $room->city }}</p>
                            </div>
                        </a>
                    @empty
                        <div class="col-span-2 p-6 text-center text-xs text-slate-400 border border-dashed rounded-xl">No rental properties listed yet.</div>
                    @endforelse
                </div>
            </div>

            <!-- Right Column: Popular Properties for Sale -->
            <div class="space-y-4">
                <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                    <div class="flex items-center gap-2">
                        <span class="w-8 h-8 rounded-lg bg-purple-100 text-purple-600 flex items-center justify-center font-bold text-sm">
                            <i class="fas fa-tag"></i>
                        </span>
                        <div>
                            <h2 class="text-lg font-black text-slate-900">Properties For Sale (Buy)</h2>
                            <p class="text-xs text-slate-500">Houses, flats &amp; plots for sale</p>
                        </div>
                    </div>
                    <a href="{{ route('rooms.index', ['purpose' => 'sell']) }}" class="text-xs font-extrabold text-purple-600 hover:text-purple-700 transition flex items-center gap-1">
                        View All <i class="fas fa-arrow-right text-[10px]"></i>
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @forelse($sellRooms as $room)
                        @php
                            $roomImg = $room->cover_image ?: 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=500&q=80';
                        @endphp
                        <a href="{{ route('rooms.show', $room->slug ?: $room->id) }}" class="mini-prop-card group bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition">
                            <div class="relative h-32 overflow-hidden bg-slate-100">
                                <img src="{{ $roomImg }}" alt="{{ $room->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                <span class="absolute top-2 left-2 bg-purple-600 text-white text-[9px] font-black px-2 py-0.5 rounded shadow">
                                    BUY
                                </span>
                                <span class="absolute bottom-2 left-2 bg-slate-900/90 text-white text-xs font-black px-2.5 py-0.5 rounded backdrop-blur">
                                    @if(($room->price ?: 4500000) >= 10000000)
                                        ₹{{ round(($room->price ?: 4500000) / 10000000, 2) }} Cr
                                    @elseif(($room->price ?: 4500000) >= 100000)
                                        ₹{{ round(($room->price ?: 4500000) / 100000, 2) }} Lakh
                                    @else
                                        ₹{{ number_format($room->price ?: $room->rent) }}
                                    @endif
                                </span>
                            </div>
                            <div class="p-3">
                                <h3 class="font-extrabold text-xs text-slate-900 line-clamp-1 group-hover:text-purple-600 transition">{{ $room->title }}</h3>
                                <p class="text-[11px] text-slate-500 mt-1 truncate"><i class="fas fa-location-dot text-slate-400 mr-1"></i>{{ $room->locality ?: $room->city }}</p>
                            </div>
                        </a>
                    @empty
                        <div class="col-span-2 p-6 text-center text-xs text-slate-400 border border-dashed rounded-xl">No properties for sale listed yet.</div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</section>

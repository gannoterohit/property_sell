<section class="market-section py-14 bg-slate-50/70 border-y border-slate-200/80">
    <div class="market-wrap">
        <!-- Section Header with Interactive Purpose Switcher Tabs -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-extrabold uppercase tracking-wider border border-emerald-200">
                    <i class="fas fa-star text-emerald-600"></i> Handpicked Properties
                </span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 mt-2 tracking-tight">
                    Featured Properties @if($displayCity)in {{ $displayCity }}@endif
                </h2>
                <p class="text-sm text-slate-600 mt-1 font-medium">Explore hand-verified flats, independent houses, PGs &amp; villas.</p>
            </div>

            <!-- Modern Segmented Tabs -->
            <div class="flex items-center gap-1 bg-white p-1.5 rounded-2xl border border-slate-200 shadow-sm self-start sm:self-auto">
                <button type="button" onclick="switchShowcaseTab('rent')" id="tabBtnRent" class="px-5 py-2 rounded-xl text-xs font-black transition-all duration-200 flex items-center gap-2 bg-emerald-600 text-white shadow-sm">
                    <i class="fas fa-key text-[11px]"></i>
                    <span>For Rent</span>
                    <span class="px-1.5 py-0.5 rounded-full bg-white/20 text-white text-[10px]">{{ $rentRooms->count() }}</span>
                </button>
                <button type="button" onclick="switchShowcaseTab('sell')" id="tabBtnSell" class="px-5 py-2 rounded-xl text-xs font-black transition-all duration-200 flex items-center gap-2 text-slate-600 hover:text-slate-900 hover:bg-slate-100">
                    <i class="fas fa-tag text-[11px]"></i>
                    <span>For Sale (Buy)</span>
                    <span class="px-1.5 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[10px]">{{ $sellRooms->count() }}</span>
                </button>
            </div>
        </div>

        <!-- Tab Panel 1: Rent Properties (Full-Width 4-Column Responsive Grid) -->
        <div id="showcaseRentPanel" class="showcase-tab-content">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($rentRooms as $room)
                    @php
                        $roomImg = $room->cover_image ?: 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=600&q=80';
                    @endphp
                    <div class="modern-property-card group bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                        <!-- Card Image Box -->
                        <div class="relative aspect-[16/10] overflow-hidden bg-slate-100">
                            <a href="{{ route('rooms.show', $room->slug ?: $room->id) }}">
                                <img src="{{ $roomImg }}" alt="{{ $room->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">
                            </a>
                            <!-- Badges -->
                            <div class="absolute top-3 left-3 flex items-center gap-1.5">
                                <span class="bg-blue-600 text-white text-[10px] font-black px-2.5 py-0.5 rounded-md uppercase tracking-wider shadow">
                                    Rent
                                </span>
                                @if($room->is_featured || $room->is_verified ?? true)
                                    <span class="bg-emerald-600 text-white text-[10px] font-bold px-2 py-0.5 rounded-md shadow flex items-center gap-1">
                                        <i class="fas fa-shield-check text-[9px]"></i> Verified
                                    </span>
                                @endif
                            </div>
                            
                            @if($room->propertyType)
                                <span class="absolute top-3 right-3 bg-slate-900/80 backdrop-blur text-white text-[10px] font-bold px-2 py-0.5 rounded-md shadow">
                                    {{ $room->propertyType->name }}
                                </span>
                            @endif

                            <div class="absolute bottom-3 left-3 bg-slate-900/90 backdrop-blur text-white px-3 py-1 rounded-xl shadow">
                                <span class="text-base font-black">₹{{ number_format($room->rent ?: 8500) }}</span>
                                <span class="text-[10px] text-slate-300 font-normal">/mo</span>
                            </div>
                        </div>

                        <!-- Card Content -->
                        <div class="p-4 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="font-extrabold text-sm text-slate-900 line-clamp-1 group-hover:text-emerald-600 transition">
                                    <a href="{{ route('rooms.show', $room->slug ?: $room->id) }}">{{ $room->title }}</a>
                                </h3>
                                <p class="text-xs text-slate-500 mt-1.5 flex items-center gap-1.5 truncate">
                                    <i class="fas fa-location-dot text-emerald-600 text-[11px]"></i>
                                    <span>{{ $room->locality ?: ($room->city ?: ($displayCity ?: 'Verified Location')) }}</span>
                                </p>

                                <!-- Specs Pills -->
                                <div class="flex items-center gap-2 mt-3 pt-3 border-t border-slate-100 text-[11px] text-slate-600">
                                    @if($room->room_type)
                                        <span class="flex items-center gap-1"><i class="fas fa-door-open text-slate-400"></i> {{ $room->room_type }}</span>
                                    @endif
                                    @if($room->furnishing_status)
                                        <span class="flex items-center gap-1"><i class="fas fa-couch text-slate-400"></i> {{ ucfirst($room->furnishing_status) }}</span>
                                    @else
                                        <span class="flex items-center gap-1"><i class="fas fa-shield text-slate-400"></i> Direct Owner</span>
                                    @endif
                                </div>
                            </div>

                            <!-- Card Action Button -->
                            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-500">Zero Brokerage</span>
                                <a href="{{ route('rooms.show', $room->slug ?: $room->id) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white font-extrabold text-xs transition duration-200">
                                    View Details <i class="fas fa-arrow-right text-[10px]"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-12 text-center text-sm text-slate-500 bg-white border border-dashed rounded-2xl">
                        <i class="fas fa-home text-3xl text-slate-300 mb-2 block"></i>
                        No rental properties found in this location.
                    </div>
                @endforelse
            </div>

            <div class="mt-8 text-center">
                <a href="{{ route('rooms.index', ['purpose' => 'rent']) }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-extrabold text-xs transition shadow-md">
                    Explore All Rental Properties <i class="fas fa-arrow-right text-xs"></i>
                </a>
            </div>
        </div>

        <!-- Tab Panel 2: Sell / Buy Properties (Full-Width 4-Column Responsive Grid) -->
        <div id="showcaseSellPanel" class="showcase-tab-content hidden">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($sellRooms as $room)
                    @php
                        $roomImg = $room->cover_image ?: 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=600&q=80';
                    @endphp
                    <div class="modern-property-card group bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                        <!-- Card Image Box -->
                        <div class="relative aspect-[16/10] overflow-hidden bg-slate-100">
                            <a href="{{ route('rooms.show', $room->slug ?: $room->id) }}">
                                <img src="{{ $roomImg }}" alt="{{ $room->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">
                            </a>
                            <!-- Badges -->
                            <div class="absolute top-3 left-3 flex items-center gap-1.5">
                                <span class="bg-purple-600 text-white text-[10px] font-black px-2.5 py-0.5 rounded-md uppercase tracking-wider shadow">
                                    BUY / SALE
                                </span>
                                <span class="bg-amber-500 text-slate-950 text-[10px] font-black px-2 py-0.5 rounded-md shadow flex items-center gap-1">
                                    <i class="fas fa-fire text-[9px]"></i> HOT
                                </span>
                            </div>
                            
                            @if($room->propertyType)
                                <span class="absolute top-3 right-3 bg-slate-900/80 backdrop-blur text-white text-[10px] font-bold px-2 py-0.5 rounded-md shadow">
                                    {{ $room->propertyType->name }}
                                </span>
                            @endif

                            <div class="absolute bottom-3 left-3 bg-slate-900/90 backdrop-blur text-white px-3 py-1 rounded-xl shadow">
                                <span class="text-base font-black">
                                    @if(($room->price ?: 4500000) >= 10000000)
                                        ₹{{ round(($room->price ?: 4500000) / 10000000, 2) }} Cr
                                    @elseif(($room->price ?: 4500000) >= 100000)
                                        ₹{{ round(($room->price ?: 4500000) / 100000, 2) }} Lakh
                                    @else
                                        ₹{{ number_format($room->price ?: $room->rent) }}
                                    @endif
                                </span>
                            </div>
                        </div>

                        <!-- Card Content -->
                        <div class="p-4 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="font-extrabold text-sm text-slate-900 line-clamp-1 group-hover:text-purple-600 transition">
                                    <a href="{{ route('rooms.show', $room->slug ?: $room->id) }}">{{ $room->title }}</a>
                                </h3>
                                <p class="text-xs text-slate-500 mt-1.5 flex items-center gap-1.5 truncate">
                                    <i class="fas fa-location-dot text-purple-600 text-[11px]"></i>
                                    <span>{{ $room->locality ?: ($room->city ?: ($displayCity ?: 'Prime Location')) }}</span>
                                </p>

                                <!-- Specs Pills -->
                                <div class="flex items-center gap-2 mt-3 pt-3 border-t border-slate-100 text-[11px] text-slate-600">
                                    <span class="flex items-center gap-1"><i class="fas fa-house-chimney text-slate-400"></i> Ready to Move</span>
                                    <span class="flex items-center gap-1"><i class="fas fa-certificate text-slate-400"></i> Freehold</span>
                                </div>
                            </div>

                            <!-- Card Action Button -->
                            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-500">Verified Seller</span>
                                <a href="{{ route('rooms.show', $room->slug ?: $room->id) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-purple-50 hover:bg-purple-600 text-purple-700 hover:text-white font-extrabold text-xs transition duration-200">
                                    View Details <i class="fas fa-arrow-right text-[10px]"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-12 text-center text-sm text-slate-500 bg-white border border-dashed rounded-2xl">
                        <i class="fas fa-building text-3xl text-slate-300 mb-2 block"></i>
                        No properties for sale listed yet.
                    </div>
                @endforelse
            </div>

            <div class="mt-8 text-center">
                <a href="{{ route('rooms.index', ['purpose' => 'sell']) }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-extrabold text-xs transition shadow-md">
                    Explore All Properties For Sale <i class="fas fa-arrow-right text-xs"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<script>
function switchShowcaseTab(tab) {
    const rentPanel = document.getElementById('showcaseRentPanel');
    const sellPanel = document.getElementById('showcaseSellPanel');
    const tabBtnRent = document.getElementById('tabBtnRent');
    const tabBtnSell = document.getElementById('tabBtnSell');

    if (tab === 'rent') {
        rentPanel.classList.remove('hidden');
        sellPanel.classList.add('hidden');
        tabBtnRent.className = 'px-5 py-2 rounded-xl text-xs font-black transition-all duration-200 flex items-center gap-2 bg-emerald-600 text-white shadow-sm';
        tabBtnSell.className = 'px-5 py-2 rounded-xl text-xs font-black transition-all duration-200 flex items-center gap-2 text-slate-600 hover:text-slate-900 hover:bg-slate-100';
    } else {
        rentPanel.classList.add('hidden');
        sellPanel.classList.remove('hidden');
        tabBtnSell.className = 'px-5 py-2 rounded-xl text-xs font-black transition-all duration-200 flex items-center gap-2 bg-purple-600 text-white shadow-sm';
        tabBtnRent.className = 'px-5 py-2 rounded-xl text-xs font-black transition-all duration-200 flex items-center gap-2 text-slate-600 hover:text-slate-900 hover:bg-slate-100';
    }
}
</script>

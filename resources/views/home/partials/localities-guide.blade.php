<section class="market-section py-8">
    <div class="market-wrap">
        <div class="bg-slate-900 text-white rounded-3xl p-6 lg:p-8 border border-slate-800 shadow-2xl relative overflow-hidden">
            <div class="flex flex-col lg:flex-row items-stretch justify-between gap-8 relative z-10">
                
                <!-- Left Column: Title & Description -->
                <div class="lg:w-5/12 flex flex-col justify-between space-y-4">
                    <div>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-indigo-500/20 text-indigo-300 text-[10px] font-extrabold uppercase tracking-wider border border-indigo-500/30">
                            <i class="fas fa-location-crosshairs"></i> Explore {{ $displayCity ?: 'Localities' }}
                        </span>
                        <h2 class="text-2xl lg:text-3xl font-black text-white mt-3 leading-tight">
                            Discover the Best Localities in {{ $displayCity ?: 'your city' }}
                        </h2>
                        <p class="text-xs text-slate-300 mt-2 leading-relaxed">
                            From top educational &amp; IT hubs to prime residential colonies, find your perfect location with direct owner contacts.
                        </p>
                    </div>
                    <div class="pt-2">
                        <a href="{{ route('rooms.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-extrabold text-xs transition shadow-lg">
                            Explore All Localities <i class="fas fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                </div>

                <!-- Right Column: Locality Chips Grid -->
                <div class="lg:w-7/12 bg-white/5 border border-white/10 p-5 rounded-2xl backdrop-blur-xl">
                    <h3 class="text-xs font-bold text-slate-300 uppercase tracking-wider mb-3 flex items-center gap-2">
                        <i class="fas fa-map-pin text-amber-400"></i> Popular Destinations @if($displayCity)in {{ $displayCity }}@endif
                    </h3>
                    <div class="flex flex-wrap gap-2">
                        @if(isset($popularLocations) && $popularLocations->count() > 0)
                            @foreach($popularLocations->take(12) as $loc)
                                <a href="{{ route('rooms.index', ['city' => $loc->name]) }}" class="group bg-white/10 hover:bg-indigo-600 border border-white/10 text-white px-3 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5">
                                    <i class="fas fa-location-dot text-indigo-400 group-hover:text-white transition text-[10px]"></i>
                                    <span>{{ $loc->name }}</span>
                                    <span class="bg-white/20 px-1.5 py-0.2 rounded-full text-[9px] text-slate-200 group-hover:bg-white/30">{{ $loc->total }}</span>
                                </a>
                            @endforeach
                        @else
                            @foreach(['Vijay Nagar', 'Palasia', 'Super Corridor', 'Rau', 'Scheme No. 54', 'Bhawarkua', 'Indore Bypass', 'AB Road', 'Mg Road'] as $hub)
                                <a href="{{ route('rooms.index', ['search' => $hub]) }}" class="group bg-white/10 hover:bg-indigo-600 border border-white/10 text-white px-3 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5">
                                    <i class="fas fa-location-dot text-indigo-400 group-hover:text-white transition text-[10px]"></i>
                                    <span>{{ $hub }}</span>
                                </a>
                            @endforeach
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<section class="market-section py-8">
    <div class="market-wrap">
        <div class="bg-gradient-to-br from-white via-slate-50 to-indigo-50/30 text-slate-900 rounded-3xl p-6 lg:p-8 border border-slate-200/80 shadow-xl relative overflow-hidden">
            <div class="flex flex-col lg:flex-row items-stretch justify-between gap-8 relative z-10">
                
                <!-- Left Column: Title & Description -->
                <div class="lg:w-5/12 flex flex-col justify-between space-y-4">
                    <div>
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-indigo-100 text-indigo-800 text-[11px] font-extrabold uppercase tracking-wider border border-indigo-200">
                            <i class="fas fa-location-crosshairs text-indigo-600"></i> Explore Localities @if($displayCity)in {{ $displayCity }}@endif
                        </span>
                        <h2 class="text-2xl lg:text-3xl font-black text-slate-900 mt-3 leading-tight">
                            Discover the Best Localities @if($displayCity)in {{ $displayCity }}@else in Your City @endif
                        </h2>
                        <p class="text-sm text-slate-600 mt-2.5 leading-relaxed font-medium">
                            From top educational &amp; IT hubs to prime residential colonies, find your perfect location with direct owner contacts.
                        </p>
                    </div>
                    <div class="pt-2">
                        <a href="{{ route('rooms.index') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-extrabold text-xs transition shadow-md shadow-blue-500/20">
                            Explore All Localities <i class="fas fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                </div>

                <!-- Right Column: Locality Chips Grid -->
                <div class="lg:w-7/12 bg-white border border-slate-200/90 p-5 rounded-2xl shadow-sm">
                    <h3 class="text-xs font-black text-slate-800 uppercase tracking-wider mb-3.5 flex items-center gap-2">
                        <i class="fas fa-map-pin text-indigo-600"></i> Popular Destinations @if($displayCity)in {{ $displayCity }}@endif
                    </h3>
                    <div class="flex flex-wrap gap-2.5">
                        @if(isset($popularLocations) && $popularLocations->count() > 0)
                            @foreach($popularLocations->take(12) as $loc)
                                <a href="{{ route('rooms.index', ['city' => $loc->name]) }}" class="group bg-slate-50 hover:bg-indigo-600 border border-slate-200 hover:border-indigo-600 text-slate-800 hover:text-white px-3.5 py-2 rounded-xl text-xs font-extrabold transition-all duration-200 flex items-center gap-2 shadow-xs">
                                    <i class="fas fa-location-dot text-indigo-600 group-hover:text-white transition text-[11px]"></i>
                                    <span>{{ $loc->name }}</span>
                                    <span class="bg-indigo-100 text-indigo-700 px-2 py-0.5 rounded-full text-[10px] font-black group-hover:bg-white/20 group-hover:text-white transition">{{ $loc->total }}</span>
                                </a>
                            @endforeach
                        @else
                            @foreach(['Arera Colony', 'MP Nagar', 'Kolar Road', 'Vijay Nagar', 'Palasia', 'Super Corridor', 'Bhawarkua', 'Indore Bypass', 'AB Road'] as $hub)
                                <a href="{{ route('rooms.index', ['search' => $hub]) }}" class="group bg-slate-50 hover:bg-indigo-600 border border-slate-200 hover:border-indigo-600 text-slate-800 hover:text-white px-3.5 py-2 rounded-xl text-xs font-extrabold transition-all duration-200 flex items-center gap-2 shadow-xs">
                                    <i class="fas fa-location-dot text-indigo-600 group-hover:text-white transition text-[11px]"></i>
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


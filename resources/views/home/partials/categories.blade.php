<section class="market-section py-14 bg-white">
    <div class="market-wrap">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 text-[11px] font-extrabold uppercase tracking-wider border border-emerald-200">
                    <i class="fas fa-compass text-emerald-600"></i> Browse by Category
                </span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 mt-2 tracking-tight">
                    Explore Real Estate @if($displayCity)in {{ $displayCity }}@endif
                </h2>
                <p class="text-sm text-slate-600 mt-1 font-medium">Find verified rental rooms, buy properties, townships &amp; commercial spaces.</p>
            </div>
            
            <a href="{{ route('rooms.index') }}" class="text-xs font-black text-emerald-600 hover:text-emerald-700 flex items-center gap-1 self-start sm:self-auto transition">
                All Properties <i class="fas fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- 1. Rent Card -->
            <a href="{{ route('rooms.index', ['purpose' => 'rent']) }}" class="cat-feature-card group bg-white border border-slate-200/90 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                <div class="relative aspect-[16/10] overflow-hidden bg-slate-900">
                    <img src="https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=600&q=80" alt="Properties for Rent" width="600" height="375" loading="lazy" decoding="async" crossorigin="anonymous" referrerpolicy="no-referrer" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 opacity-90">
                    <span class="absolute top-3 left-3 bg-emerald-600 text-white text-[10px] font-black px-2.5 py-1 rounded-lg uppercase tracking-wider shadow">
                        <i class="fas fa-key mr-1"></i> For Rent
                    </span>
                </div>
                <div class="p-4 bg-white">
                    <div class="flex items-center justify-between">
                        <h3 class="font-black text-sm text-slate-900 group-hover:text-emerald-600 transition">Rental Properties</h3>
                        <i class="fas fa-arrow-right text-xs text-slate-500 group-hover:text-emerald-600 group-hover:translate-x-1 transition-all"></i>
                    </div>
                    <p class="text-xs text-slate-600 mt-1 font-semibold">Flats · Rooms · PGs · Hostels</p>
                </div>
            </a>

            <!-- 2. Buy Card -->
            <a href="{{ route('rooms.index', ['purpose' => 'sell']) }}" class="cat-feature-card group bg-white border border-slate-200/90 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                <div class="relative aspect-[16/10] overflow-hidden bg-slate-900">
                    <img src="https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=600&q=80" alt="Properties for Sale" width="600" height="375" loading="lazy" decoding="async" crossorigin="anonymous" referrerpolicy="no-referrer" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 opacity-90">
                    <span class="absolute top-3 left-3 bg-purple-600 text-white text-[10px] font-black px-2.5 py-1 rounded-lg uppercase tracking-wider shadow">
                        <i class="fas fa-tag mr-1"></i> Buy / Sale
                    </span>
                </div>
                <div class="p-4 bg-white">
                    <div class="flex items-center justify-between">
                        <h3 class="font-black text-sm text-slate-900 group-hover:text-purple-600 transition">Properties For Sale</h3>
                        <i class="fas fa-arrow-right text-xs text-slate-500 group-hover:text-purple-600 group-hover:translate-x-1 transition-all"></i>
                    </div>
                    <p class="text-xs text-slate-600 mt-1 font-semibold">Houses · Villas · Luxury Flats</p>
                </div>
            </a>

            <!-- 3. Colonies Card -->
            <a href="{{ route('colonies.index') }}" class="cat-feature-card group bg-white border border-slate-200/90 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                <div class="relative aspect-[16/10] overflow-hidden bg-slate-900">
                    <img src="https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?w=600&q=80" alt="Colonies & Townships" width="600" height="375" loading="lazy" decoding="async" crossorigin="anonymous" referrerpolicy="no-referrer" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 opacity-90">
                    <span class="absolute top-3 left-3 bg-emerald-600 text-white text-[10px] font-black px-2.5 py-1 rounded-lg uppercase tracking-wider shadow">
                        <i class="fas fa-map-location-dot mr-1"></i> Townships
                    </span>
                </div>
                <div class="p-4 bg-white">
                    <div class="flex items-center justify-between">
                        <h3 class="font-black text-sm text-slate-900 group-hover:text-emerald-600 transition">Colonies &amp; Plots</h3>
                        <i class="fas fa-arrow-right text-xs text-slate-500 group-hover:text-emerald-600 group-hover:translate-x-1 transition-all"></i>
                    </div>
                    <p class="text-xs text-slate-600 mt-1 font-semibold">RERA Townships · Gated Plots</p>
                </div>
            </a>

            <!-- 4. Commercial / Featured Card -->
            <a href="{{ route('rooms.index', ['is_featured' => 1]) }}" class="cat-feature-card group bg-white border border-slate-200/90 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                <div class="relative aspect-[16/10] overflow-hidden bg-slate-900">
                    <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=600&q=80" alt="New Projects" width="600" height="375" loading="lazy" decoding="async" crossorigin="anonymous" referrerpolicy="no-referrer" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 opacity-90">
                    <span class="absolute top-3 left-3 bg-amber-600 text-white text-[10px] font-black px-2.5 py-1 rounded-lg uppercase tracking-wider shadow">
                        <i class="fas fa-star mr-1"></i> Featured
                    </span>
                </div>
                <div class="p-4 bg-white">
                    <div class="flex items-center justify-between">
                        <h3 class="font-black text-sm text-slate-900 group-hover:text-amber-600 transition">Featured Projects</h3>
                        <i class="fas fa-arrow-right text-xs text-slate-500 group-hover:text-amber-600 group-hover:translate-x-1 transition-all"></i>
                    </div>
                    <p class="text-xs text-slate-600 mt-1 font-semibold">Prime Commercial &amp; Premium</p>
                </div>
            </a>
        </div>
    </div>
</section>

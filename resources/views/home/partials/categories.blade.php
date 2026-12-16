@php
    $showRent = \App\Models\Setting::isRentEnabled();
    $showSell = \App\Models\Setting::isSellEnabled();
    $showColonies = \App\Models\Setting::isColoniesEnabled();
    $visibleCatCount = ($showRent ? 1 : 0) + ($showSell ? 1 : 0) + ($showColonies ? 1 : 0) + 1;
    $catGridCols = match($visibleCatCount) {
        1 => 'grid-cols-1 max-w-md',
        2 => 'grid-cols-1 sm:grid-cols-2',
        3 => 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3',
        default => 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-4',
    };
@endphp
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
                <p class="text-sm text-slate-600 mt-1 font-medium">
                    Find verified {{ collect([$showRent ? 'rental rooms & flats' : null, $showSell ? 'properties to buy' : null, $showColonies ? 'townships' : null, 'commercial spaces'])->filter()->join(', ') }}.
                </p>
            </div>
            
            @if($showRent || $showSell)
            <a href="{{ route('rooms.index') }}" class="text-xs font-black text-emerald-600 hover:text-emerald-700 flex items-center gap-1 self-start sm:self-auto transition">
                All Properties <i class="fas fa-arrow-right text-[10px]"></i>
            </a>
            @endif
        </div>

        <div class="grid {{ $catGridCols }} category-grid category-grid-{{ $visibleCatCount }} gap-6">
            @if($showRent)
            <!-- 1. Rent Card -->
            <a href="{{ route('rooms.index', ['purpose' => 'rent']) }}" class="cat-feature-card group bg-white border border-slate-200/90 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                <div class="relative aspect-[16/10] overflow-hidden flex items-center justify-center" style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);">
                    <i class="fas fa-house-chimney text-5xl text-white/30 group-hover:scale-110 transition-transform duration-500"></i>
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
            @endif

            @if($showSell)
            <!-- 2. Buy Card -->
            <a href="{{ route('rooms.index', ['purpose' => 'sell']) }}" class="cat-feature-card group bg-white border border-slate-200/90 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                <div class="relative aspect-[16/10] overflow-hidden bg-gradient-to-br from-purple-600 to-indigo-900 flex items-center justify-center">
                    <i class="fas fa-building text-5xl text-white/30 group-hover:scale-110 transition-transform duration-500"></i>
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
            @endif

            @if($showColonies)
            <!-- 3. Colonies Card -->
            <a href="{{ route('colonies.index') }}" class="cat-feature-card group bg-white border border-slate-200/90 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                <div class="relative aspect-[16/10] overflow-hidden bg-gradient-to-br from-teal-600 to-slate-900 flex items-center justify-center">
                    <i class="fas fa-map-location-dot text-5xl text-white/30 group-hover:scale-110 transition-transform duration-500"></i>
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
            @endif

            <!-- 4. Commercial / Featured Card -->
            <a href="{{ route('rooms.index', ['is_featured' => 1]) }}" class="cat-feature-card group bg-white border border-slate-200/90 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                <div class="relative aspect-[16/10] overflow-hidden flex items-center justify-center" style="background: linear-gradient(135deg, var(--secondary) 0%, #0f172a 100%);">
                    <i class="fas fa-city text-5xl text-white/30 group-hover:scale-110 transition-transform duration-500"></i>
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

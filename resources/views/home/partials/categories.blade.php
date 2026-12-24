@php
    $showRent = \App\Models\Setting::isRentEnabled();
    $showSell = \App\Models\Setting::isSellEnabled();
    $showColonies = \App\Models\Setting::isColoniesEnabled();
    $visibleCatCount = ($showRent ? 1 : 0) + ($showSell ? 1 : 0) + ($showColonies ? 1 : 0);

    // When only 1 listing module (Rent OR Sell) is active, expand into dynamic Property Type cards
    // so the landing page fills 100% width with zero awkward blank space.
    $singleModuleMode = $visibleCatCount === 1 && ($showRent || $showSell);
    $singlePurpose = $showRent ? 'rent' : 'sell';
    $typeCards = collect();

    if ($singleModuleMode && isset($propertyTypes) && $propertyTypes->count() > 0) {
        $typeCounts = \App\Models\Room::publicVisible()
            ->where('purpose', $singlePurpose)
            ->when(!empty($displayCity), fn ($q) => $q->where('city', 'like', '%' . $displayCity . '%'))
            ->selectRaw('property_type_id, COUNT(*) as total')
            ->groupBy('property_type_id')
            ->pluck('total', 'property_type_id');

        $typeIcons = [
            'room' => 'fa-bed',
            'pg' => 'fa-users',
            'flat' => 'fa-building',
            'house' => 'fa-house-chimney',
            'villa' => 'fa-house-laptop',
            'office' => 'fa-briefcase',
            'shop' => 'fa-store',
            'warehouse' => 'fa-warehouse',
            'plot-land' => 'fa-map',
        ];
        $typeGradients = [
            'linear-gradient(135deg, #f97316 0%, #b45309 100%)',
            'linear-gradient(135deg, #059669 0%, #115e59 100%)',
            'linear-gradient(135deg, #4f46e5 0%, #1e3a8a 100%)',
            'linear-gradient(135deg, #334155 0%, #0f172a 100%)',
        ];

        $sortedTypes = $propertyTypes
            ->sortByDesc(fn ($t) => (int) ($typeCounts[$t->id] ?? 0))
            ->take(4)
            ->values();

        $typeCards = $sortedTypes->map(function ($type, $idx) use ($typeCounts, $typeIcons, $typeGradients, $singlePurpose) {
            $localImgPath = "categories/{$type->slug}.jpg";
            $imageUrl = \Illuminate\Support\Facades\Storage::disk('public')->exists($localImgPath)
                ? asset('storage/' . $localImgPath)
                : null;

            return [
                'id' => $type->id,
                'name' => $type->name,
                'slug' => $type->slug,
                'count' => (int) ($typeCounts[$type->id] ?? 0),
                'icon' => $typeIcons[$type->slug] ?? 'fa-house-chimney',
                'gradient' => $typeGradients[$idx % count($typeGradients)],
                'image' => $imageUrl,
                'purpose' => $singlePurpose,
            ];
        });
    }

    $renderedCount = $singleModuleMode && $typeCards->count() > 0 ? $typeCards->count() : $visibleCatCount;
    $catGridCols = match($renderedCount) {
        1 => 'grid-cols-1',
        2 => 'grid-cols-1 sm:grid-cols-2',
        4 => 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-4',
        default => 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3',
    };
@endphp
@if($visibleCatCount > 0)
<section class="market-section py-14 bg-white">
    <div class="market-wrap">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 text-[11px] font-extrabold uppercase tracking-wider border border-emerald-200">
                    <i class="fas fa-compass text-emerald-600"></i> Browse by Category
                </span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 mt-2 tracking-tight">
                    @if($singleModuleMode && $showRent)
                        Explore Rental Categories @if($displayCity)in {{ $displayCity }}@endif
                    @elseif($singleModuleMode && $showSell)
                        Explore Sale Categories @if($displayCity)in {{ $displayCity }}@endif
                    @else
                        Explore Real Estate @if($displayCity)in {{ $displayCity }}@endif
                    @endif
                </h2>
                <p class="text-sm text-slate-600 mt-1 font-medium">
                    Find verified {{ collect([$showRent ? 'rental rooms & flats' : null, $showSell ? 'properties to buy' : null, $showColonies ? 'townships' : null])->filter()->join(', ') }}.
                </p>
            </div>
            
            @if($showRent || $showSell)
            <a href="{{ route('rooms.index') }}" class="text-xs font-black text-emerald-600 hover:text-emerald-700 flex items-center gap-1 self-start sm:self-auto transition">
                All Properties <i class="fas fa-arrow-right text-[10px]"></i>
            </a>
            @endif
        </div>

        <div class="grid {{ $catGridCols }} category-grid category-grid-{{ $renderedCount }} gap-6">
            @if($singleModuleMode && $typeCards->count() > 0)
                @foreach($typeCards as $card)
                <a href="{{ route('rooms.index', ['purpose' => $card['purpose'], 'property_type_id' => $card['id']]) }}" class="cat-feature-card group bg-white border border-slate-200/90 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                    <div class="relative aspect-[16/10] overflow-hidden flex items-center justify-center" style="background: {{ $card['gradient'] }};">
                        @if($card['image'])
                            <img src="{{ $card['image'] }}" alt="{{ $card['name'] }}" loading="lazy" decoding="async" style="opacity:1;" class="loaded absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute inset-0" style="background: linear-gradient(180deg, rgba(15,23,42,0.18) 0%, rgba(15,23,42,0.05) 45%, rgba(15,23,42,0.55) 100%);"></div>
                        @else
                            <i class="fas {{ $card['icon'] }} text-5xl text-white/30 group-hover:scale-110 transition-transform duration-500"></i>
                        @endif
                        <span class="relative z-10 absolute top-3 left-3 bg-white/95 text-slate-900 text-[10px] font-black px-2.5 py-1 rounded-lg uppercase tracking-wider shadow">
                            {{ $card['purpose'] === 'rent' ? 'For Rent' : 'For Sale' }}
                        </span>
                        @if($card['count'] > 0)
                        <span class="relative z-10 absolute bottom-3 right-3 bg-slate-900/85 backdrop-blur text-white text-[10px] font-bold px-2.5 py-1 rounded-lg shadow">
                            {{ $card['count'] }} {{ $card['count'] === 1 ? 'Listing' : 'Listings' }}
                        </span>
                        @endif
                    </div>
                    <div class="p-4 bg-white">
                        <div class="flex items-center justify-between">
                            <h3 class="font-black text-sm text-slate-900 group-hover:text-emerald-600 transition">{{ $card['name'] }}</h3>
                            <i class="fas fa-arrow-right text-xs text-slate-500 group-hover:text-emerald-600 group-hover:translate-x-1 transition-all"></i>
                        </div>
                        <p class="text-xs text-slate-600 mt-1 font-semibold">
                            {{ $card['count'] > 0 ? 'Verified options available now' : 'Explore all ' . strtolower($card['name']) . ' options' }}
                        </p>
                    </div>
                </a>
                @endforeach
            @else
                @php
                    $rentCatImg = \Illuminate\Support\Facades\Storage::disk('public')->exists('categories/rent.jpg') ? asset('storage/categories/rent.jpg') : null;
                    $sellCatImg = \Illuminate\Support\Facades\Storage::disk('public')->exists('categories/sell.jpg') ? asset('storage/categories/sell.jpg') : null;
                    $colCatImg = \Illuminate\Support\Facades\Storage::disk('public')->exists('categories/colonies.jpg') ? asset('storage/categories/colonies.jpg') : null;
                @endphp
                @if($showRent)
                <!-- 1. Rent Card -->
                <a href="{{ route('rooms.index', ['purpose' => 'rent']) }}" class="cat-feature-card group bg-white border border-slate-200/90 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                    <div class="relative aspect-[16/10] overflow-hidden flex items-center justify-center" style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);">
                        @if($rentCatImg)
                            <img src="{{ $rentCatImg }}" alt="Rental Properties" loading="lazy" decoding="async" style="opacity:1;" class="loaded absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute inset-0" style="background: linear-gradient(180deg, rgba(15,23,42,0.18) 0%, rgba(15,23,42,0.05) 45%, rgba(15,23,42,0.5) 100%);"></div>
                        @else
                            <i class="fas fa-house-chimney text-5xl text-white/30 group-hover:scale-110 transition-transform duration-500"></i>
                        @endif
                        <span class="relative z-10 absolute top-3 left-3 bg-emerald-600 text-white text-[10px] font-black px-2.5 py-1 rounded-lg uppercase tracking-wider shadow">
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
                    <div class="relative aspect-[16/10] overflow-hidden flex items-center justify-center" style="background: linear-gradient(135deg, #7c3aed 0%, #312e81 100%);">
                        @if($sellCatImg)
                            <img src="{{ $sellCatImg }}" alt="Properties For Sale" loading="lazy" decoding="async" style="opacity:1;" class="loaded absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute inset-0" style="background: linear-gradient(180deg, rgba(15,23,42,0.18) 0%, rgba(15,23,42,0.05) 45%, rgba(15,23,42,0.5) 100%);"></div>
                        @else
                            <i class="fas fa-building text-5xl text-white/30 group-hover:scale-110 transition-transform duration-500"></i>
                        @endif
                        <span class="relative z-10 absolute top-3 left-3 bg-purple-600 text-white text-[10px] font-black px-2.5 py-1 rounded-lg uppercase tracking-wider shadow">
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
                    <div class="relative aspect-[16/10] overflow-hidden flex items-center justify-center" style="background: linear-gradient(135deg, #0d9488 0%, #0f172a 100%);">
                        @if($colCatImg)
                            <img src="{{ $colCatImg }}" alt="Colonies & Plots" loading="lazy" decoding="async" style="opacity:1;" class="loaded absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute inset-0" style="background: linear-gradient(180deg, rgba(15,23,42,0.18) 0%, rgba(15,23,42,0.05) 45%, rgba(15,23,42,0.5) 100%);"></div>
                        @else
                            <i class="fas fa-map-location-dot text-5xl text-white/30 group-hover:scale-110 transition-transform duration-500"></i>
                        @endif
                        <span class="relative z-10 absolute top-3 left-3 bg-emerald-600 text-white text-[10px] font-black px-2.5 py-1 rounded-lg uppercase tracking-wider shadow">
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
            @endif
        </div>
    </div>
</section>
@endif

@php
    $showRent = \App\Models\Setting::isRentEnabled();
    $showSell = \App\Models\Setting::isSellEnabled();
    $showColonies = \App\Models\Setting::isColoniesEnabled();
    $visibleCatCount = ($showRent ? 1 : 0) + ($showSell ? 1 : 0) + ($showColonies ? 1 : 0);

    $singleModuleMode = $visibleCatCount === 1 && ($showRent || $showSell);
    $singlePurpose = $showRent ? 'rent' : 'sell';
    $typeCards = collect();

    if ($singleModuleMode && isset($propertyTypes) && $propertyTypes->count() > 0) {
        $typeStats = \App\Models\Room::publicVisible()
            ->where('purpose', $singlePurpose)
            ->when(!empty($displayCity), fn ($q) => $q->where('city', 'like', '%' . $displayCity . '%'))
            ->selectRaw('property_type_id, COUNT(*) as total, MIN(' . ($singlePurpose === 'sell' ? 'price' : 'rent') . ') as min_price')
            ->groupBy('property_type_id')
            ->get()
            ->keyBy('property_type_id');
        $typeCounts = $typeStats->map(fn ($r) => (int) $r->total);
        $typeMinPrices = $typeStats->map(fn ($r) => (float) ($r->min_price ?? 0));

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
            'linear-gradient(135deg, #f97316 0%, #9a3412 100%)',
            'linear-gradient(135deg, #059669 0%, #0f766e 100%)',
            'linear-gradient(135deg, #4f46e5 0%, #1e3a8a 100%)',
            'linear-gradient(135deg, #334155 0%, #0f172a 100%)',
        ];

        $typeCards = $propertyTypes
            ->sortByDesc(fn ($t) => (int) ($typeCounts[$t->id] ?? 0))
            ->take(4)
            ->values()
            ->map(function ($type, $idx) use ($typeCounts, $typeMinPrices, $typeIcons, $typeGradients, $singlePurpose) {
                $imageUrl = $type->image_url;

                return [
                    'id' => $type->id,
                    'name' => $type->name,
                    'slug' => $type->slug,
                    'count' => (int) ($typeCounts[$type->id] ?? 0),
                    'min_price' => (float) ($typeMinPrices[$type->id] ?? 0),
                    'icon' => $typeIcons[$type->slug] ?? 'fa-house-chimney',
                    'gradient' => $typeGradients[$idx % count($typeGradients)],
                    'image' => $imageUrl,
                    'purpose' => $singlePurpose,
                ];
            });
    }

    $renderedCount = $singleModuleMode && $typeCards->count() > 0 ? $typeCards->count() : $visibleCatCount;
@endphp
@if($visibleCatCount > 0)
<section class="apna-section apna-section-light">
    <div class="market-wrap">
        <div class="apna-section-head">
            <div>
                <h2 class="apna-heading">
                    @if($singleModuleMode && $showRent)
                        Browse by space @if($displayCity)in {{ $displayCity }}@endif
                    @elseif($singleModuleMode && $showSell)
                        Browse properties for sale @if($displayCity)in {{ $displayCity }}@endif
                    @else
                        Explore properties @if($displayCity)in {{ $displayCity }}@endif
                    @endif
                </h2>
                <p class="apna-subheading">
                    Verified {{ collect([$showRent ? 'rooms, flats & PGs' : null, $showSell ? 'homes to buy' : null, $showColonies ? 'townships & plots' : null])->filter()->join(', ') }} listed directly for you.
                </p>
            </div>
            @if($showRent || $showSell)
                <a href="{{ route('rooms.index') }}" class="apna-link-more">
                    View all <i class="fas fa-arrow-right"></i>
                </a>
            @endif
        </div>

        <div class="apna-cat-grid apna-cat-grid-{{ $renderedCount }}">
            @if($singleModuleMode && $typeCards->count() > 0)
                @foreach($typeCards as $card)
                <a href="{{ route('rooms.index', ['purpose' => $card['purpose'], 'property_type_id' => $card['id']]) }}" class="apna-cat-tile" style="background: {{ $card['gradient'] }};">
                    @if($card['image'])
                        <img src="{{ $card['image'] }}" alt="{{ $card['name'] }}" loading="lazy" decoding="async" class="loaded">
                    @else
                        <i class="fas {{ $card['icon'] }} apna-cat-fallback-icon"></i>
                    @endif
                    <div class="apna-cat-scrim"></div>
                    <div class="apna-cat-content">
                        <div class="apna-cat-title-row">
                            <i class="fas {{ $card['icon'] }} apna-cat-m-icon md:hidden"></i>
                            <h3>{{ $card['name'] }}</h3>
                        </div>
                        <span class="apna-cat-sub">
                            @if($card['count'] > 0)
                                {{ $card['count'] }} {{ $card['count'] === 1 ? 'listing' : 'listings' }}@if(!empty($card['min_price']) && $card['min_price'] > 0) &middot; <strong class="apna-cat-price">From ₹{{ number_format($card['min_price']) }}{{ $card['purpose'] === 'rent' ? '/mo' : '' }}</strong>@endif
                            @else
                                Explore {{ strtolower($card['name']) }} options
                            @endif
                        </span>
                    </div>
                </a>
                @endforeach
            @else
                @php
                    $moduleTiles = array_values(array_filter([
                        $showRent ? [
                            'href' => route('rooms.index', ['purpose' => 'rent']),
                            'title' => 'For Rent',
                            'meta' => 'Flats · Rooms · PGs',
                            'img' => 'categories/rent.jpg',
                            'bg' => 'linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%)',
                            'icon' => 'fa-house-chimney',
                        ] : null,
                        $showSell ? [
                            'href' => route('rooms.index', ['purpose' => 'sell']),
                            'title' => 'Buy / Sale',
                            'meta' => 'Houses · Villas · Flats',
                            'img' => 'categories/sell.jpg',
                            'bg' => 'linear-gradient(135deg, #7c3aed 0%, #312e81 100%)',
                            'icon' => 'fa-building',
                        ] : null,
                        $showColonies ? [
                            'href' => route('colonies.index'),
                            'title' => 'Colonies & Plots',
                            'meta' => 'RERA Townships · Plots',
                            'img' => 'categories/colonies.jpg',
                            'bg' => 'linear-gradient(135deg, #0d9488 0%, #0f172a 100%)',
                            'icon' => 'fa-map-location-dot',
                        ] : null,
                    ]));
                @endphp
                @foreach($moduleTiles as $tile)
                <a href="{{ $tile['href'] }}" class="apna-cat-tile" style="background: {{ $tile['bg'] }};">
                    @if(\Illuminate\Support\Facades\Storage::disk('public')->exists($tile['img']))
                        <img src="{{ asset('storage/' . $tile['img']) }}" alt="{{ $tile['title'] }}" loading="lazy" decoding="async" class="loaded">
                    @else
                        <i class="fas {{ $tile['icon'] }} apna-cat-fallback-icon"></i>
                    @endif
                    <div class="apna-cat-scrim"></div>
                    <div class="apna-cat-content">
                        <span class="apna-cat-count">{{ $tile['meta'] }}</span>
                        <div class="apna-cat-title-row">
                            <h3>{{ $tile['title'] }}</h3>
                            <span class="apna-cat-arrow"><i class="fas fa-arrow-right"></i></span>
                        </div>
                    </div>
                </a>
                @endforeach
            @endif
        </div>
    </div>
</section>
@endif

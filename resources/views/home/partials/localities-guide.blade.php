@php
    $locVal = fn (string $k, string $d = '') => ($v = trim((string) \App\Models\Setting::get($k))) !== '' ? $v : $d;
    $locationsList = (isset($popularLocations) && $popularLocations->count() > 0)
        ? $popularLocations->take(10)
        : collect();
@endphp
@if($locationsList->count() > 0)
<section class="apna-section apna-section-light">
    <div class="market-wrap">
        <div class="apna-section-head">
            <div>
                <h2 class="apna-heading">
                    {{ $locVal('home_localities_title', 'Popular neighborhoods') }} @if(!empty($displayCity))in {{ $displayCity }}@endif
                </h2>
                <p class="apna-subheading">
                    {{ $locVal('home_localities_desc', 'Jump straight into areas with live verified listings right now.') }}
                </p>
            </div>
            <a href="{{ route('rooms.index', array_filter(['city' => $displayCity])) }}" class="apna-link-more">
                All localities <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        <div class="apna-locality-grid">
            @foreach($locationsList as $hub)
                <a href="{{ route('rooms.index', array_filter(['city' => $displayCity, 'search' => $hub->name])) }}" class="apna-locality-card">
                    <span class="apna-locality-card-icon"><i class="fas fa-location-dot"></i></span>
                    <div class="apna-locality-card-body">
                        <strong>{{ $hub->name }}</strong>
                        <small>{{ $hub->total }} {{ (int) $hub->total === 1 ? 'verified listing' : 'verified listings' }}</small>
                    </div>
                    <i class="fas fa-arrow-right apna-locality-card-arrow"></i>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

@extends('layouts.public')

@section('title', 'Map Search - Find Properties Near You | ' . \App\Models\Setting::get('website_name', 'ApnaNest'))

@section('content')
<div class="ms-wrapper">
    <header class="ms-header">
        <div class="ms-container">
            <div class="ms-header-inner">
                <div class="ms-brand">
                    <button type="button" onclick="history.length > 1 ? history.back() : (window.location.href='{{ route('home') }}')" class="ms-back-btn" title="Go back" aria-label="Go back">
                        <i class="fas fa-arrow-left"></i>
                        <span class="ms-back-text">Back</span>
                    </button>
                    <div class="ms-brand-icon">
                        <i class="fas fa-map-marked-alt"></i>
                    </div>
                    <div>
                        <h1 class="ms-title">Map Search</h1>
                        <p class="ms-subtitle">Explore verified properties across the map</p>
                    </div>
                </div>

                <div class="ms-stats">
                    <div class="ms-stat-chip">
                        <i class="fas fa-building"></i>
                        <span class="ms-stat-value" id="roomCount">{{ count($markers) }}</span>
                        <span class="ms-stat-label">Properties</span>
                    </div>
                    <div class="ms-stat-chip">
                        <i class="fas fa-location-dot"></i>
                        <span class="ms-stat-value" id="cityCount">{{ $cities->count() }}</span>
                        <span class="ms-stat-label">Cities</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="ms-filterbar-wrap">
            <div class="ms-container">
                <div class="ms-filterbar">
                    <div class="ms-filter-group">
                        <label class="ms-filter-label" for="cityFilter"><i class="fas fa-city"></i> City</label>
                        <div class="ms-select-wrap">
                            <select id="cityFilter" class="ms-input">
                                <option value="">All Cities</option>
                                @foreach($cities as $city)
                                    <option value="{{ $city->name }}">{{ $city->name }}</option>
                                @endforeach
                            </select>
                            <i class="fas fa-chevron-down ms-select-caret"></i>
                        </div>
                    </div>

                    @php
                        $mapRentEnabled = \App\Models\Setting::isRentEnabled();
                        $mapSellEnabled = \App\Models\Setting::isSellEnabled();
                    @endphp

                    @if($mapRentEnabled && $mapSellEnabled)
                        <div class="ms-filter-group">
                            <label class="ms-filter-label" for="purposeFilter"><i class="fas fa-tags"></i> Purpose</label>
                            <div class="ms-select-wrap">
                                <select id="purposeFilter" class="ms-input">
                                    <option value="">All (Rent &amp; Buy)</option>
                                    <option value="rent">For Rent</option>
                                    <option value="sell">For Sale / Buy</option>
                                </select>
                                <i class="fas fa-chevron-down ms-select-caret"></i>
                            </div>
                        </div>
                    @elseif($mapRentEnabled)
                        <input type="hidden" id="purposeFilter" value="rent">
                    @elseif($mapSellEnabled)
                        <input type="hidden" id="purposeFilter" value="sell">
                    @endif

                    <div class="ms-filter-group">
                        <label class="ms-filter-label" for="minRent"><i class="fas fa-indian-rupee-sign"></i> Min Budget</label>
                        <input type="number" id="minRent" placeholder="0" class="ms-input" min="0">
                    </div>

                    <div class="ms-filter-group">
                        <label class="ms-filter-label" for="maxRent"><i class="fas fa-indian-rupee-sign"></i> Max Budget</label>
                        <input type="number" id="maxRent" placeholder="Any" class="ms-input" min="0">
                    </div>

                    <div class="ms-filter-actions">
                        <button id="searchBtn" type="button" class="ms-btn ms-btn-primary">
                            <i class="fas fa-search"></i> Search
                        </button>
                        <button id="resetBtn" type="button" class="ms-btn ms-btn-ghost">
                            <i class="fas fa-rotate"></i> Reset
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div id="loadingBar" class="ms-loading-bar hidden">
            <div class="ms-loading-bar-inner"></div>
        </div>
    </header>

    <div class="ms-map-area">
        <div id="map"></div>

        <div id="emptyState" class="ms-empty-state hidden">
            <div class="ms-empty-icon"><i class="fas fa-map-marked-alt"></i></div>
            <h3 class="ms-empty-title">No properties found</h3>
            <p class="ms-empty-text">Try adjusting filters or zooming out to explore more areas.</p>
        </div>

        <div class="ms-floating-card">
            <div class="ms-floating-card-row">
                <div class="ms-floating-dot"></div>
                <span>Drag the map to explore</span>
            </div>
            <div class="ms-floating-card-row">
                <i class="fas fa-mouse-pointer" style="color: var(--accent-gold, #C8A45D);"></i>
                <span>Click any price badge for details</span>
            </div>
        </div>
    </div>
</div>

@include('partials.google-maps-loader')

<script>
(function () {
    'use strict';

    const initialMarkers = @json($markers);
    let map = null;
    let infoWindow = null;
    let googleMarkers = [];
    let gmapsRef = null;
    let allMarkers = initialMarkers.slice();
    let isLoading = false;
    let moveTimer = null;

    const $ = (id) => document.getElementById(id);

    function showLoading(show) {
        const bar = $('loadingBar');
        if (bar) bar.classList.toggle('hidden', !show);
    }

    function setRoomCount(n) {
        $('roomCount').textContent = n;
        const empty = $('emptyState');
        if (empty) empty.classList.toggle('hidden', n !== 0);
    }

    function escapeHtml(s) {
        if (s == null) return '';
        return String(s).replace(/[&<>"']/g, function (c) {
            return ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'})[c];
        });
    }

    function formatShortPrice(m) {
        const isSell = Boolean(m.is_for_sell || m.purpose === 'sell');
        const val = isSell ? Number(m.price || 0) : Number(m.rent || 0);
        if (!val || isNaN(val)) return isSell ? 'Sale' : 'Rent';
        if (val >= 10000000) return '₹' + (val / 10000000).toFixed(1).replace(/\.0$/, '') + 'Cr';
        if (val >= 100000) return '₹' + (val / 100000).toFixed(1).replace(/\.0$/, '') + 'L';
        if (val >= 1000) return '₹' + (val / 1000).toFixed(val % 1000 === 0 ? 0 : 1) + 'k';
        return '₹' + val;
    }

    function formatFullPrice(m) {
        const isSell = Boolean(m.is_for_sell || m.purpose === 'sell');
        const val = isSell ? Number(m.price || 0) : Number(m.rent || 0);
        return {
            price: val ? '₹' + val.toLocaleString('en-IN') : (isSell ? 'Price on Call' : 'Rent on Call'),
            unit: isSell ? '' : ' / month'
        };
    }

    function buildPopupHtml(m) {
        const title = escapeHtml(m.title || 'Untitled Property');
        const city = escapeHtml(m.city || '');
        const area = escapeHtml(m.area || '');
        const loc = [area, city].filter(Boolean).join(', ') || 'Verified Location';
        const isSell = Boolean(m.is_for_sell || m.purpose === 'sell');
        const priceObj = formatFullPrice(m);
        const badge = `<span class="ms-popup-tag">${isSell ? 'For Sale' : 'For Rent'}</span>`;
        const img = m.thumb
            ? `<img class="ms-popup-img" src="${escapeHtml(m.thumb)}" alt="${title}" onerror="this.onerror=null;this.src='{{ asset('assets/images/default-room.svg') }}'">`
            : `<img class="ms-popup-img" src="{{ asset('assets/images/default-room.svg') }}" alt="${title}">`;
        const url = escapeHtml(m.url || '#');

        return `
            <a href="${url}" class="ms-popup-card">
                <div class="ms-popup-media">
                    ${img}
                    ${badge}
                </div>
                <div class="ms-popup-content">
                    <div>
                        <span class="ms-popup-amount">${priceObj.price}</span>
                        <span class="ms-popup-unit">${priceObj.unit}</span>
                    </div>
                    <h4 class="ms-popup-heading">${title}</h4>
                    <p class="ms-popup-address"><i class="fas fa-location-dot"></i> <span>${loc}</span></p>
                    <div class="ms-popup-action">
                        <span class="ms-popup-btn">View Details <i class="fas fa-arrow-right"></i></span>
                    </div>
                </div>
            </a>
        `;
    }

    function clearMarkers() {
        googleMarkers.forEach(mk => mk.setMap(null));
        googleMarkers = [];
    }

    function renderMarkers(markers) {
        if (!map || !gmapsRef) return;
        clearMarkers();

        markers.forEach(m => {
            if (!m.lat || !m.lng) return;
            const shortPrice = formatShortPrice(m);
            const marker = new gmapsRef.Marker({
                position: { lat: Number(m.lat), lng: Number(m.lng) },
                map: map,
                title: m.title || 'Property',
                label: {
                    text: shortPrice,
                    color: '#0f172a',
                    fontSize: '11px',
                    fontWeight: '700',
                },
            });

            marker.addListener('click', () => {
                if (!infoWindow) infoWindow = new gmapsRef.InfoWindow({ maxWidth: 290 });
                infoWindow.setContent(buildPopupHtml(m));
                infoWindow.open(map, marker);
            });

            googleMarkers.push(marker);
        });
        setRoomCount(markers.length);
    }

    function fitToMarkers(markers) {
        if (!map || !gmapsRef) return;
        const valid = markers.filter(m => m.lat && m.lng);
        if (!valid.length) return;
        const bounds = new gmapsRef.LatLngBounds();
        valid.forEach(m => bounds.extend({ lat: Number(m.lat), lng: Number(m.lng) }));
        map.fitBounds(bounds, 40);
    }

    function debounce(fn, ms) {
        let t;
        return function () { clearTimeout(t); t = setTimeout(fn, ms); };
    }

    function initMap() {
        const mapEl = $('map');
        if (!mapEl) return;
        if (!window.ApnaGoogleMaps) return;

        $('searchBtn')?.addEventListener('click', manualSearch);
        $('resetBtn')?.addEventListener('click', resetFilters);

        ['cityFilter', 'purposeFilter'].forEach(id => {
            const el = $(id);
            if (el) el.addEventListener('change', manualSearch);
        });
        ['minRent', 'maxRent'].forEach(id => {
            const el = $(id);
            if (el) el.addEventListener('input', debounce(manualSearch, 600));
        });

        window.ApnaGoogleMaps.load().then((gmaps) => {
            gmapsRef = gmaps;
            const defaultCenter = initialMarkers.length > 0
                ? { lat: Number(initialMarkers[0].lat), lng: Number(initialMarkers[0].lng) }
                : { lat: 23.2599, lng: 77.4126 };
            const defaultZoom = initialMarkers.length > 0 ? 12 : 6;

            map = new gmaps.Map(mapEl, {
                center: defaultCenter,
                zoom: defaultZoom,
                mapTypeControl: false,
                streetViewControl: false,
                fullscreenControl: true,
            });
            infoWindow = new gmaps.InfoWindow({ maxWidth: 290 });

            renderMarkers(allMarkers);
            if (initialMarkers.length > 0) {
                setTimeout(() => fitToMarkers(initialMarkers), 120);
            }
            map.addListener('idle', scheduleReload);
        }).catch(() => {
            window.ApnaGoogleMaps.renderUnavailable(mapEl);
            setRoomCount(0);
        });
    }

    function scheduleReload() {
        if (moveTimer) clearTimeout(moveTimer);
        moveTimer = setTimeout(() => fetchMarkersInView(), 900);
    }

    function fetchMarkersInView() {
        if (isLoading) return Promise.resolve();
        isLoading = true;
        showLoading(true);

        const params = new URLSearchParams();
        const city = $('cityFilter')?.value || '';
        const purpose = $('purposeFilter')?.value || '';
        const minRent = $('minRent')?.value || '';
        const maxRent = $('maxRent')?.value || '';
        if (city) params.set('city', city);
        if (purpose) params.set('purpose', purpose);
        if (minRent) params.set(purpose === 'sell' ? 'min_price' : 'min_rent', minRent);
        if (maxRent) params.set(purpose === 'sell' ? 'max_price' : 'max_rent', maxRent);
        params.set('format', 'json');

        return fetch(`${window.location.pathname}?${params.toString()}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
        })
            .then(r => { if (!r.ok) throw new Error('Network error'); return r.json(); })
            .then(data => {
                allMarkers = data.markers || [];
                renderMarkers(allMarkers);
            })
            .catch(() => {})
            .finally(() => {
                isLoading = false;
                showLoading(false);
            });
    }

    function manualSearch() {
        if (moveTimer) { clearTimeout(moveTimer); moveTimer = null; }
        fetchMarkersInView().then(() => {
            if (allMarkers.length > 0) fitToMarkers(allMarkers);
        });
    }

    function resetFilters() {
        if ($('cityFilter')) $('cityFilter').value = '';
        if ($('purposeFilter')) $('purposeFilter').value = '';
        if ($('minRent')) $('minRent').value = '';
        if ($('maxRent')) $('maxRent').value = '';
        if (initialMarkers.length > 0) fitToMarkers(initialMarkers);
        manualSearch();
    }

    document.addEventListener('DOMContentLoaded', initMap);
})();
</script>
@endsection

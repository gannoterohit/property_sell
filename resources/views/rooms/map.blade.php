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

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
(function () {
    'use strict';

    const initialMarkers = @json($markers);
    let map, markersLayer;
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

    function renderMarkers(markers) {
        if (!markersLayer) return;
        markersLayer.clearLayers();

        markers.forEach(m => {
            if (!m.lat || !m.lng) return;
            const isSell = Boolean(m.is_for_sell || m.purpose === 'sell');
            const shortPrice = formatShortPrice(m);
            const iconHtml = `<div class="ms-price-pill"><i class="fas ${isSell ? 'fa-tag' : 'fa-home'}"></i><span>${shortPrice}</span></div>`;
            const icon = L.divIcon({
                className: 'custom-price-marker',
                html: iconHtml,
                iconSize: [null, null],
                iconAnchor: [35, 14],
                popupAnchor: [0, -16],
            });
            const marker = L.marker([m.lat, m.lng], { icon });

            marker.bindPopup(buildPopupHtml(m), {
                maxWidth: 280,
                minWidth: 268,
                autoPan: true,
                autoPanPadding: [25, 25],
                className: 'ms-clean-popup'
            });

            marker.on('popupopen', (e) => {
                const pill = e.target.getElement()?.querySelector('.ms-price-pill');
                if (pill) pill.classList.add('is-active');
            });
            marker.on('popupclose', (e) => {
                const pill = e.target.getElement()?.querySelector('.ms-price-pill');
                if (pill) pill.classList.remove('is-active');
            });

            markersLayer.addLayer(marker);
        });
        setRoomCount(markers.length);
    }

    function computeBounds(markers) {
        const valid = markers.filter(m => m.lat && m.lng);
        if (!valid.length) return null;
        return [
            [Math.min(...valid.map(m => m.lat)), Math.min(...valid.map(m => m.lng))],
            [Math.max(...valid.map(m => m.lat)), Math.max(...valid.map(m => m.lng))]
        ];
    }

    function debounce(fn, ms) {
        let t;
        return function () { clearTimeout(t); t = setTimeout(fn, ms); };
    }

    function initMap() {
        const defaultCenter = initialMarkers.length > 0
            ? [initialMarkers[0].lat, initialMarkers[0].lng]
            : [23.2599, 77.4126];
        const defaultZoom = initialMarkers.length > 0 ? 12 : 6;

        map = L.map('map', { zoomControl: true }).setView(defaultCenter, defaultZoom);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors',
            maxZoom: 19,
        }).addTo(map);

        markersLayer = L.layerGroup().addTo(map);
        renderMarkers(allMarkers);

        if (initialMarkers.length > 0) {
            setTimeout(() => {
                const b = computeBounds(initialMarkers);
                if (b) map.fitBounds(b, { padding: [40, 40], animate: false });
            }, 100);
        }

        map.on('moveend', scheduleReload);

        $('searchBtn').addEventListener('click', manualSearch);
        $('resetBtn').addEventListener('click', resetFilters);

        ['cityFilter', 'purposeFilter'].forEach(id => {
            const el = $(id);
            if (el) el.addEventListener('change', manualSearch);
        });
        ['minRent', 'maxRent'].forEach(id => {
            const el = $(id);
            if (el) el.addEventListener('input', debounce(manualSearch, 600));
        });
    }

    function scheduleReload() {
        if (moveTimer) clearTimeout(moveTimer);
        moveTimer = setTimeout(() => fetchMarkersInView(), 600);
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
            if (allMarkers.length > 0) {
                const b = computeBounds(allMarkers);
                if (b) {
                    const currentZoom = map.getZoom();
                    map.fitBounds(b, { padding: [50, 50], maxZoom: Math.max(currentZoom, 12), animate: true });
                }
            }
        });
    }

    function resetFilters() {
        if ($('cityFilter')) $('cityFilter').value = '';
        if ($('purposeFilter')) $('purposeFilter').value = '';
        if ($('minRent')) $('minRent').value = '';
        if ($('maxRent')) $('maxRent').value = '';
        if (initialMarkers.length > 0) {
            const b = computeBounds(initialMarkers);
            if (b) map.fitBounds(b, { padding: [40, 40], animate: true });
        }
        manualSearch();
    }

    document.addEventListener('DOMContentLoaded', initMap);
})();
</script>
@endsection

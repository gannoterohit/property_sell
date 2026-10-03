@extends('layouts.public')

@section('title', 'Map Search - Find Rooms Near You')

@section('content')
<div class="ms-wrapper">
    {{-- ============== TOP HEADER ============== --}}
    <header class="ms-header">
        <div class="ms-header-inner">
            <div class="ms-brand">
                <button type="button" onclick="history.length > 1 ? history.back() : (window.location.href='{{ route('home') }}')" class="ms-back-btn" title="Go back" aria-label="Go back">
                    <i class="fas fa-arrow-left"></i>
                    <span class="ms-back-text">Back</span>
                </button>
                <div class="ms-brand-icon" style="background: linear-gradient(135deg, var(--primary, #6366f1) 0%, var(--secondary, #8b5cf6) 100%); box-shadow: 0 4px 12px rgba(var(--primary-rgb, 99, 102, 241), 0.35);">
                    <i class="fas fa-map-marked-alt"></i>
                </div>
                <div>
                    <h1 class="ms-title">Map Search</h1>
                    <p class="ms-subtitle">Discover rooms around you</p>
                </div>
            </div>

            <div class="ms-stats">
                <div class="ms-stat-chip">
                    <i class="fas fa-building text-indigo-500"></i>
                    <span class="ms-stat-value" id="roomCount">{{ count($markers) }}</span>
                    <span class="ms-stat-label">Properties</span>
                </div>
                <div class="ms-stat-chip ms-stat-chip-accent">
                    <i class="fas fa-map-marker-alt text-emerald-500"></i>
                    <span class="ms-stat-value" id="cityCount">{{ $cities->count() }}</span>
                    <span class="ms-stat-label">Cities</span>
                </div>
            </div>
        </div>

        {{-- ============== FILTER BAR ============== --}}
        <div class="ms-filterbar">
            <div class="ms-filter-group">
                <label class="ms-filter-label"><i class="fas fa-city"></i> City</label>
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
                <label class="ms-filter-label"><i class="fas fa-tags"></i> Purpose</label>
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
                <label class="ms-filter-label"><i class="fas fa-indian-rupee-sign"></i> Min Budget</label>
                <input type="number" id="minRent" placeholder="0" class="ms-input" min="0">
            </div>

            <div class="ms-filter-group">
                <label class="ms-filter-label"><i class="fas fa-indian-rupee-sign"></i> Max Budget</label>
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

        <div id="loadingBar" class="ms-loading-bar">
            <div class="ms-loading-bar-inner"></div>
        </div>
    </header>

    {{-- ============== MAP ============== --}}
    <div class="ms-map-area">
        <div id="map"></div>

        {{-- Empty state --}}
        <div id="emptyState" class="ms-empty-state hidden">
            <div class="ms-empty-icon" style="background: linear-gradient(135deg, rgba(var(--primary-rgb, 99, 102, 241), 0.08) 0%, rgba(var(--secondary-rgb, 139, 92, 246), 0.08) 100%); color: var(--primary, #6366f1);">
                <i class="fas fa-map-marked-alt"></i>
            </div>
            <h3 class="ms-empty-title">No properties found</h3>
            <p class="ms-empty-text">Try changing the filters or zooming out to see more results.</p>
        </div>

        {{-- Floating info hint --}}
        <div class="ms-floating-card">
            <div class="ms-floating-card-row">
                <div class="ms-floating-dot"></div>
                <span>Drag the map to explore</span>
            </div>
            <div class="ms-floating-card-row">
                <i class="fas fa-mouse-pointer text-emerald-500"></i>
                <span>Click any price badge for details</span>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<style>
/* ============== PAGE LAYOUT ============== */
html, body { height: 100%; margin: 0; }
.ms-wrapper {
    display: flex;
    flex-direction: column;
    height: calc(100vh - 64px); /* subtract navbar */
    background: #f8fafc;
    margin-top: 0;
}

/* ============== HEADER ============== */
.ms-header {
    background: linear-gradient(135deg, #ffffff 0%, #f1f5f9 100%);
    border-bottom: 1px solid #e2e8f0;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    position: relative;
    z-index: 30;
}
.ms-header-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding: 14px 20px;
    flex-wrap: wrap;
}
.ms-brand {
    display: flex;
    align-items: center;
    gap: 12px;
}
.ms-back-btn {
    width: auto;
    padding: 0 14px 0 12px;
    height: 40px;
    border-radius: 10px;
    background: #ffffff;
    border: 1.5px solid #e2e8f0;
    color: #475569;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.15s;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    flex-shrink: 0;
    white-space: nowrap;
}
.ms-back-btn:hover {
    background: var(--primary, #6366f1);
    border-color: var(--primary, #6366f1);
    color: #ffffff;
    transform: translateX(-2px);
    box-shadow: 0 4px 10px rgba(var(--primary-rgb, 99, 102, 241), 0.3);
}
.ms-back-btn:active { transform: translateX(0); }
.ms-brand-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    box-shadow: 0 4px 12px rgba(99, 102, 241, 0.35);
}
.ms-title {
    font-size: 1.25rem;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.1;
    margin: 0;
    letter-spacing: -0.01em;
}
.ms-subtitle {
    font-size: 0.75rem;
    color: #64748b;
    margin: 2px 0 0;
    font-weight: 500;
}

.ms-stats {
    display: flex;
    gap: 10px;
    align-items: center;
}
.ms-stat-chip {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    padding: 8px 14px;
    border-radius: 999px;
    font-size: 0.8125rem;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    transition: transform 0.15s;
}
.ms-stat-chip:hover { transform: translateY(-1px); }
.ms-stat-chip-accent { background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%); border-color: #a7f3d0; }
.ms-stat-value { font-weight: 800; color: #0f172a; }
.ms-stat-label { color: #64748b; font-weight: 600; }

/* ============== FILTER BAR ============== */
.ms-filterbar {
    display: flex;
    align-items: flex-end;
    gap: 12px;
    padding: 12px 20px 16px;
    flex-wrap: wrap;
    background: #ffffff;
    border-top: 1px solid #f1f5f9;
}
.ms-filter-group {
    display: flex;
    flex-direction: column;
    gap: 4px;
    min-width: 140px;
    flex: 1 1 140px;
    max-width: 220px;
}
.ms-filter-label {
    font-size: 0.6875rem;
    font-weight: 700;
    color: #475569;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}
.ms-filter-label i { color: var(--primary, #6366f1); font-size: 0.75rem; }

.ms-input {
    width: 100%;
    height: 40px;
    padding: 0 12px;
    background: #f8fafc;
    border: 1.5px solid #e2e8f0;
    border-radius: 10px;
    font-size: 0.875rem;
    color: #0f172a;
    font-weight: 500;
    transition: all 0.15s;
    font-family: inherit;
}
.ms-input:hover { border-color: #cbd5e1; }
.ms-input:focus { outline: none; background: #ffffff; border-color: var(--primary, #6366f1); box-shadow: 0 0 0 3px rgba(var(--primary-rgb, 99, 102, 241), 0.12); }

.ms-select-wrap { position: relative; }
.ms-select-wrap .ms-input {
    appearance: none;
    -webkit-appearance: none;
    padding-right: 32px;
    cursor: pointer;
}
.ms-select-caret {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    font-size: 0.75rem;
    pointer-events: none;
}

.ms-filter-actions {
    display: flex;
    gap: 8px;
    align-items: flex-end;
    margin-left: auto;
}
.ms-btn {
    height: 40px;
    padding: 0 18px;
    border-radius: 10px;
    font-size: 0.875rem;
    font-weight: 700;
    cursor: pointer;
    border: 1.5px solid transparent;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.15s;
    font-family: inherit;
    white-space: nowrap;
}
.ms-btn-primary {
    background: linear-gradient(135deg, var(--primary, #6366f1) 0%, var(--secondary, #8b5cf6) 100%);
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(var(--primary-rgb, 99, 102, 241), 0.3);
}
.ms-btn-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(var(--primary-rgb, 99, 102, 241), 0.4);
}
.ms-btn-primary:active { transform: translateY(0); }
.ms-btn-ghost {
    background: #ffffff;
    color: #475569;
    border-color: #e2e8f0;
}
.ms-btn-ghost:hover {
    background: #f1f5f9;
    color: #0f172a;
}

/* ============== LOADING BAR ============== */
.ms-loading-bar {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: transparent;
    overflow: hidden;
    opacity: 0;
    transition: opacity 0.2s;
}
.ms-loading-bar:not(.hidden) { opacity: 1; }
.ms-loading-bar-inner {
    height: 100%;
    width: 40%;
    background: linear-gradient(90deg, transparent, var(--primary, #6366f1), var(--secondary, #8b5cf6), transparent);
    animation: msLoading 1.2s ease-in-out infinite;
}
@keyframes msLoading {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(350%); }
}
.hidden { display: none !important; }

/* ============== MAP AREA ============== */
.ms-map-area {
    flex: 1;
    position: relative;
    background: #e2e8f0;
}
#map { width: 100%; height: 100%; }

/* ============== EMPTY STATE ============== */
.ms-empty-state {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: rgba(255, 255, 255, 0.97);
    backdrop-filter: blur(8px);
    padding: 32px 40px;
    border-radius: 16px;
    text-align: center;
    box-shadow: 0 8px 32px rgba(15, 23, 42, 0.12);
    border: 1px solid #e2e8f0;
    z-index: 500;
    max-width: 360px;
}
.ms-empty-icon {
    width: 64px;
    height: 64px;
    margin: 0 auto 16px;
    border-radius: 50%;
    background: linear-gradient(135deg, #eef2ff 0%, #f5f3ff 100%);
    color: #6366f1;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
}
.ms-empty-title {
    font-size: 1.125rem;
    font-weight: 800;
    color: #0f172a;
    margin: 0 0 6px;
}
.ms-empty-text {
    font-size: 0.875rem;
    color: #64748b;
    margin: 0;
}

/* ============== FLOATING CARD ============== */
.ms-floating-card {
    position: absolute;
    bottom: 20px;
    left: 20px;
    background: rgba(255, 255, 255, 0.97);
    backdrop-filter: blur(10px);
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 10px 14px;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.08);
    z-index: 400;
    display: flex;
    flex-direction: column;
    gap: 6px;
}
.ms-floating-card-row {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.75rem;
    color: #475569;
    font-weight: 600;
}
.ms-floating-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #10b981;
    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
    animation: pulse 2s infinite;
}
@keyframes pulse {
    0%, 100% { box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2); }
    50% { box-shadow: 0 0 0 6px rgba(16, 185, 129, 0.05); }
}

/* ============== MODERN PRICE PILL MARKER ============== */
.custom-price-marker { background: transparent; border: 0; }
.ms-price-pill {
    background: #ffffff;
    color: #0f172a;
    font-weight: 800;
    font-size: 11px;
    padding: 4px 9px;
    border-radius: 9999px;
    border: 1.5px solid #059669;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.15), 0 0 0 2px rgba(255, 255, 255, 0.9);
    display: inline-flex;
    align-items: center;
    gap: 4px;
    cursor: pointer;
    white-space: nowrap;
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    transform-origin: center center;
}
.ms-price-pill i {
    font-size: 9px;
    color: #059669;
}
.ms-price-pill:hover,
.ms-price-pill.is-active {
    background: #059669;
    color: #ffffff;
    border-color: #059669;
    transform: scale(1.15);
    box-shadow: 0 8px 20px rgba(5, 150, 105, 0.45);
    z-index: 1000 !important;
}
.ms-price-pill:hover i,
.ms-price-pill.is-active i {
    color: #ffffff;
}
/* Sell variant (Purple) */
.ms-price-pill.sell {
    border-color: #7c3aed;
}
.ms-price-pill.sell i {
    color: #7c3aed;
}
.ms-price-pill.sell:hover,
.ms-price-pill.sell.is-active {
    background: #7c3aed;
    color: #ffffff;
    border-color: #7c3aed;
    box-shadow: 0 8px 20px rgba(124, 58, 237, 0.45);
}
.ms-price-pill.sell:hover i,
.ms-price-pill.sell.is-active i {
    color: #ffffff;
}

/* ============== CLEAN ON-MARKER LEAFLET POPUP ============== */
.leaflet-popup-content-wrapper {
    background: #ffffff;
    border-radius: 18px;
    padding: 0;
    overflow: hidden;
    box-shadow: 0 16px 36px -6px rgba(15, 23, 42, 0.22), 0 0 0 1px rgba(15, 23, 42, 0.08);
}
.leaflet-popup-content {
    margin: 0 !important;
    width: 260px !important;
    line-height: 1.4;
}
.leaflet-popup-tip {
    background: #ffffff;
    box-shadow: 0 4px 10px rgba(15, 23, 42, 0.15);
}
.leaflet-container a.leaflet-popup-close-button {
    top: 8px !important;
    right: 8px !important;
    width: 24px !important;
    height: 24px !important;
    border-radius: 50% !important;
    background: rgba(15, 23, 42, 0.7) !important;
    color: #ffffff !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    font-size: 14px !important;
    padding: 0 !important;
    line-height: 24px !important;
    z-index: 20 !important;
    transition: background 0.15s;
    border: none !important;
}
.leaflet-container a.leaflet-popup-close-button:hover {
    background: rgba(15, 23, 42, 0.95) !important;
    color: #ffffff !important;
}

.ms-popup-card {
    display: block;
    text-decoration: none;
    color: inherit;
    font-family: inherit;
}
.ms-popup-media {
    position: relative;
    width: 100%;
    height: 140px;
    background: #f1f5f9;
    overflow: hidden;
}
.ms-popup-img {
    width: 100%;
    height: 140px;
    object-fit: cover;
    display: block;
    transition: transform 0.5s ease;
}
.ms-popup-card:hover .ms-popup-img {
    transform: scale(1.06);
}
.ms-popup-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(0,0,0,0.2) 0%, transparent 40%, rgba(0,0,0,0.4) 100%);
    pointer-events: none;
}
.ms-popup-tag {
    position: absolute;
    top: 8px;
    left: 8px;
    padding: 3px 8px;
    border-radius: 6px;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    color: #ffffff;
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    z-index: 5;
}
.ms-popup-tag.rent { background: #059669; }
.ms-popup-tag.sell { background: #7c3aed; }

.ms-popup-content {
    padding: 12px 14px 14px;
}
.ms-popup-price-wrap {
    display: flex;
    align-items: baseline;
    gap: 4px;
    margin-bottom: 3px;
}
.ms-popup-amount {
    font-size: 1.15rem;
    font-weight: 900;
    color: #0f172a;
    letter-spacing: -0.5px;
    line-height: 1;
}
.ms-popup-unit {
    font-size: 0.75rem;
    font-weight: 600;
    color: #64748b;
}
.ms-popup-heading {
    font-size: 0.875rem;
    font-weight: 700;
    color: #1e293b;
    margin: 0 0 4px;
    line-height: 1.3;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.ms-popup-address {
    font-size: 0.75rem;
    color: #64748b;
    margin: 0 0 10px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    display: flex;
    align-items: center;
    gap: 4px;
}
.ms-popup-address i {
    color: #ef4444;
    font-size: 10px;
    flex-shrink: 0;
}
.ms-popup-action {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    padding-top: 8px;
    border-top: 1px solid #f1f5f9;
}
.ms-popup-btn {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 6px 14px;
    border-radius: 8px;
    font-size: 0.75rem;
    font-weight: 800;
    color: #ffffff;
    transition: all 0.2s;
}
.ms-popup-btn.rent { background: #059669; }
.ms-popup-btn.sell { background: #7c3aed; }
.ms-popup-card:hover .ms-popup-btn {
    filter: brightness(1.1);
    transform: translateX(1px);
}

/* ============== RESPONSIVE ============== */
@media (max-width: 768px) {
    .ms-wrapper { height: calc(100vh - 60px); }
    .ms-header-inner { padding: 10px 14px; gap: 10px; }
    .ms-back-btn { width: 36px; height: 36px; font-size: 12px; padding: 0; }
    .ms-back-text { display: none; }
    .ms-brand-icon { width: 38px; height: 38px; font-size: 16px; }
    .ms-title { font-size: 1.0625rem; }
    .ms-subtitle { font-size: 0.6875rem; }
    .ms-stats { gap: 6px; }
    .ms-stat-chip { padding: 6px 10px; font-size: 0.75rem; }
    .ms-stat-label { display: none; }
    .ms-filterbar { padding: 10px 14px 12px; gap: 8px; }
    .ms-filter-group { min-width: 0; flex: 1 1 calc(50% - 4px); max-width: none; }
    .ms-filter-actions { width: 100%; }
    .ms-btn { flex: 1; justify-content: center; }
    .ms-floating-card { left: 10px; bottom: 10px; padding: 8px 10px; }
    .ms-empty-state { padding: 24px 20px; max-width: 280px; }
}
</style>

<script>
(function () {
    'use strict';

    const initialMarkers = @json($markers);
    const initialCities = {{ $cities->count() }};
    let map, markersLayer;
    let allMarkers = initialMarkers.slice();
    let isLoading = false;
    let moveTimer = null;

    const $ = (id) => document.getElementById(id);

    function showLoading(show) {
        const bar = $('loadingBar');
        if (show) bar.classList.remove('hidden');
        else bar.classList.add('hidden');
    }

    function setRoomCount(n) {
        $('roomCount').textContent = n;
        const empty = $('emptyState');
        if (n === 0) empty.classList.remove('hidden');
        else empty.classList.add('hidden');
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
        if (val >= 10000000) {
            return '₹' + (val / 10000000).toFixed(1).replace(/\.0$/, '') + 'Cr';
        }
        if (val >= 100000) {
            return '₹' + (val / 100000).toFixed(1).replace(/\.0$/, '') + 'L';
        }
        if (val >= 1000) {
            return '₹' + (val / 1000).toFixed(val % 1000 === 0 ? 0 : 1) + 'k';
        }
        return '₹' + val;
    }

    function formatFullPrice(m) {
        const isSell = Boolean(m.is_for_sell || m.purpose === 'sell');
        if (isSell) {
            const val = Number(m.price || 0);
            return {
                price: val ? '₹' + val.toLocaleString('en-IN') : 'Price on Call',
                unit: ''
            };
        } else {
            const val = Number(m.rent || 0);
            return {
                price: val ? '₹' + val.toLocaleString('en-IN') : 'Rent on Call',
                unit: ' / month'
            };
        }
    }

    function buildPopupHtml(m) {
        const title = escapeHtml(m.title || 'Untitled Property');
        const city = escapeHtml(m.city || '');
        const area = escapeHtml(m.area || '');
        const loc = [area, city].filter(Boolean).join(', ') || 'Indore';
        const isSell = Boolean(m.is_for_sell || m.purpose === 'sell');
        const priceObj = formatFullPrice(m);
        const badge = isSell
            ? `<span class="ms-popup-tag sell">For Sale</span>`
            : `<span class="ms-popup-tag rent">Rent</span>`;
        const img = m.thumb
            ? `<img class="ms-popup-img" src="${escapeHtml(m.thumb)}" alt="${title}" onerror="this.onerror=null;this.src='{{ asset('assets/images/default-room.svg') }}'">`
            : `<img class="ms-popup-img" src="{{ asset('assets/images/default-room.svg') }}" alt="${title}">`;
        const url = escapeHtml(m.url || '#');

        return `
            <a href="${url}" class="ms-popup-card">
                <div class="ms-popup-media">
                    ${img}
                    <div class="ms-popup-overlay"></div>
                    ${badge}
                </div>
                <div class="ms-popup-content">
                    <div class="ms-popup-price-wrap">
                        <span class="ms-popup-amount">${priceObj.price}</span>
                        <span class="ms-popup-unit">${priceObj.unit}</span>
                    </div>
                    <h4 class="ms-popup-heading">${title}</h4>
                    <p class="ms-popup-address"><i class="fas fa-location-dot"></i> <span>${loc}</span></p>
                    <div class="ms-popup-action">
                        <span class="ms-popup-btn ${isSell ? 'sell' : 'rent'}">View Details <i class="fas fa-arrow-right"></i></span>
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
            const iconHtml = `<div class="ms-price-pill ${isSell ? 'sell' : 'rent'}"><i class="fas ${isSell ? 'fa-tag' : 'fa-home'}"></i><span>${shortPrice}</span></div>`;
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
                minWidth: 260,
                autoPan: true,
                autoPanPadding: [25, 25],
                className: 'ms-clean-popup'
            });

            marker.on('popupopen', (e) => {
                const pill = e.target.getElement() ? e.target.getElement().querySelector('.ms-price-pill') : null;
                if (pill) pill.classList.add('is-active');
            });
            marker.on('popupclose', (e) => {
                const pill = e.target.getElement() ? e.target.getElement().querySelector('.ms-price-pill') : null;
                if (pill) pill.classList.remove('is-active');
            });

            markersLayer.addLayer(marker);
        });
        setRoomCount(markers.length);
    }

    function computeBounds(markers) {
        if (!markers.length) return null;
        const valid = markers.filter(m => m.lat && m.lng);
        if (!valid.length) return null;
        const lats = valid.map(m => m.lat);
        const lngs = valid.map(m => m.lng);
        return [[Math.min(...lats), Math.min(...lngs)], [Math.max(...lats), Math.max(...lngs)]];
    }

    function debounce(fn, ms) {
        let t;
        return function () { clearTimeout(t); t = setTimeout(fn, ms); };
    }

    function initMap() {
        const defaultCenter = initialMarkers.length > 0
            ? [initialMarkers[0].lat, initialMarkers[0].lng]
            : [22.7196, 75.8577];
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
        const city = $('cityFilter') ? $('cityFilter').value : '';
        const purpose = $('purposeFilter') ? $('purposeFilter').value : '';
        const minRent = $('minRent') ? $('minRent').value : '';
        const maxRent = $('maxRent') ? $('maxRent').value : '';
        if (city) params.set('city', city);
        if (purpose) params.set('purpose', purpose);
        if (minRent) {
            if (purpose === 'sell') params.set('min_price', minRent);
            else params.set('min_rent', minRent);
        }
        if (maxRent) {
            if (purpose === 'sell') params.set('max_price', maxRent);
            else params.set('max_rent', maxRent);
        }
        params.set('format', 'json');

        const url = `${window.location.pathname}?${params.toString()}`;

        return fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } })
            .then(r => {
                if (!r.ok) throw new Error('Network error');
                return r.json();
            })
            .then(data => {
                allMarkers = data.markers || [];
                renderMarkers(allMarkers);
            })
            .catch(err => {
                console.warn('Map fetch failed, keeping existing markers:', err);
            })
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

@extends('layouts.public')

@php
    $siteName = \App\Models\Setting::get('website_name', config('app.name', 'RoomRental'));
    $activeCity = request('city') ?: session('user_city');
@endphp

@section('title', 'Verified Real Estate Agencies & Consultants' . ($activeCity ? ' in ' . $activeCity : '') . ' | ' . $siteName)
@section('description', 'Find and connect directly with top KYC-verified real estate consultants and agencies' . ($activeCity ? ' in ' . $activeCity : '') . '. Browse verified rental flats, rooms, plots and commercial properties with zero unlock charges.')

@push('styles')
<style>
    /* ========================================================
       AGENCY DIRECTORY - PREMIUM LIGHT THEME (100% SELF-CONTAINED)
       ======================================================== */
    .agency-page-wrapper {
        background-color: #f8fafc;
        min-height: 100vh;
        color: #0f172a;
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
    }

    /* Light Clean Hero */
    .agency-hero-clean {
        background: linear-gradient(180deg, #ffffff 0%, #f1f5f9 100%);
        border-bottom: 1px solid #e2e8f0;
        padding: 2.25rem 1rem 2.5rem;
    }

    .agency-hero-container {
        max-width: 1140px;
        margin: 0 auto;
    }

    .agency-pill-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 12px;
        border-radius: 9999px;
        background-color: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #047857;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 0.75rem;
    }

    .agency-pill-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background-color: #10b981;
    }

    .agency-main-title {
        font-size: clamp(24px, 3.2vw, 34px);
        font-weight: 900;
        color: #0f172a;
        line-height: 1.2;
        letter-spacing: -0.02em;
        margin: 0 0 0.5rem;
    }

    .agency-title-accent {
        color: #059669;
    }

    .agency-subtext {
        font-size: 13.5px;
        color: #64748b;
        line-height: 1.6;
        max-width: 680px;
        margin: 0 0 1.5rem;
        font-weight: 500;
    }

    /* Hero Stat Pills */
    .agency-stats-row {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 1.5rem;
    }

    .agency-stat-chip-clean {
        display: flex;
        align-items: center;
        gap: 8px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        padding: 6px 14px;
        border-radius: 9999px;
        font-size: 12px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.03);
    }

    .agency-stat-chip-clean strong {
        color: #0f172a;
        font-weight: 800;
    }

    .agency-stat-chip-clean span {
        color: #64748b;
    }

    /* Integrated Search Card */
    .agency-search-box {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 16px;
        padding: 10px;
        box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.06), 0 4px 6px -2px rgba(15, 23, 42, 0.03);
    }

    .agency-search-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 8px;
    }

    @media (min-width: 768px) {
        .agency-search-grid {
            grid-template-columns: 2fr 1.2fr 1.2fr auto;
        }
    }

    .agency-input-field {
        width: 100%;
        padding: 10px 14px 10px 36px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 600;
        color: #0f172a;
        outline: none;
        box-sizing: border-box;
        transition: all 0.2s ease;
    }

    .agency-input-field:focus {
        background: #ffffff;
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.12);
    }

    .agency-select-field {
        width: 100%;
        padding: 10px 14px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 600;
        color: #0f172a;
        outline: none;
        cursor: pointer;
        box-sizing: border-box;
        transition: all 0.2s ease;
    }

    .agency-select-field:focus {
        background: #ffffff;
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.12);
    }

    .agency-search-btn-v2 {
        background: #059669;
        color: #ffffff;
        font-weight: 800;
        font-size: 13px;
        padding: 10px 22px;
        border-radius: 12px;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: all 0.2s ease;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25);
        white-space: nowrap;
    }

    .agency-search-btn-v2:hover {
        background: #047857;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(5, 150, 105, 0.35);
    }

    .agency-reset-btn-v2 {
        background: #f1f5f9;
        color: #475569;
        padding: 10px 14px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        border: 1px solid #e2e8f0;
        transition: all 0.15s ease;
    }

    .agency-reset-btn-v2:hover {
        background: #e2e8f0;
        color: #0f172a;
    }

    /* Cards Grid */
    .agency-cards-wrapper {
        max-width: 1140px;
        margin: 2.5rem auto 0;
        padding: 0 1rem;
    }

    .agency-grid-layout {
        display: grid;
        grid-template-columns: 1fr;
        gap: 24px;
    }

    @media (min-width: 768px) {
        .agency-grid-layout {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (min-width: 1024px) {
        .agency-grid-layout {
            grid-template-columns: repeat(2, 1fr);
            max-width: 900px;
            margin: 0 auto;
        }
    }

    /* Premium Agency Card */
    .modern-broker-card {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 20px;
        padding: 22px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
    }

    .modern-broker-card:hover {
        transform: translateY(-4px);
        border-color: #10b981;
        box-shadow: 0 16px 32px -6px rgba(16, 185, 129, 0.12), 0 4px 12px rgba(15, 23, 42, 0.04);
    }

    .broker-card-top {
        display: flex;
        align-items: flex-start;
        gap: 14px;
    }

    .broker-avatar-box {
        width: 60px;
        height: 60px;
        border-radius: 16px;
        background: linear-gradient(135deg, #059669 0%, #064e3b 100%);
        color: #ffffff;
        font-size: 24px;
        font-weight: 900;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        position: relative;
        box-shadow: 0 4px 10px rgba(5, 150, 105, 0.2);
        overflow: hidden;
    }

    .broker-avatar-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .broker-verified-badge {
        position: absolute;
        bottom: -2px;
        right: -2px;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background-color: #10b981;
        color: #ffffff;
        font-size: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid #ffffff;
    }

    .broker-info-col {
        flex: 1;
        min-width: 0;
    }

    .broker-tags-strip {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
        margin-bottom: 4px;
    }

    .broker-badge-emerald {
        background-color: #ecfdf5;
        color: #047857;
        border: 1px solid #a7f3d0;
        padding: 2px 7px;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        gap: 3px;
    }

    .broker-badge-slate {
        background-color: #f1f5f9;
        color: #334155;
        border: 1px solid #e2e8f0;
        padding: 2px 7px;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 700;
    }

    .broker-agency-title {
        font-size: 16px;
        font-weight: 900;
        color: #0f172a;
        margin: 0;
        line-height: 1.3;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .broker-agency-title a {
        color: inherit;
        text-decoration: none;
        transition: color 0.15s ease;
    }

    .broker-agency-title a:hover {
        color: #059669;
    }

    .broker-agent-name {
        font-size: 12px;
        color: #64748b;
        margin: 3px 0 0;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    /* Details row */
    .broker-address-row {
        margin-top: 12px;
        font-size: 12px;
        color: #475569;
        display: flex;
        align-items: center;
        gap: 6px;
        font-weight: 500;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .broker-license-pill {
        margin-top: 8px;
        padding: 4px 10px;
        background: #fffbeb;
        border: 1px solid #fef3c7;
        color: #92400e;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    /* 2 Metrics Boxes */
    .broker-metrics-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        margin-top: 14px;
        padding-top: 12px;
        border-top: 1px solid #f1f5f9;
    }

    .broker-metric-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 8px 12px;
    }

    .broker-metric-label {
        font-size: 9.5px;
        font-weight: 800;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        display: block;
    }

    .broker-metric-value {
        font-size: 13px;
        font-weight: 900;
        color: #0f172a;
        margin-top: 2px;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    /* Actions Footer */
    .broker-actions-footer {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 16px;
        padding-top: 14px;
        border-top: 1px solid #f1f5f9;
    }

    .broker-btn-primary {
        flex: 1;
        background: #0f172a;
        color: #ffffff;
        font-size: 12px;
        font-weight: 800;
        padding: 9px 14px;
        border-radius: 10px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: all 0.2s ease;
    }

    .broker-btn-primary:hover {
        background: #059669;
    }

    .broker-btn-wa {
        background: #ecfdf5;
        color: #047857;
        border: 1px solid #a7f3d0;
        font-size: 12px;
        font-weight: 800;
        padding: 9px 12px;
        border-radius: 10px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: all 0.2s ease;
    }

    .broker-btn-wa:hover {
        background: #10b981;
        color: #ffffff;
        border-color: #10b981;
    }

    .broker-btn-call {
        width: 36px;
        height: 36px;
        background: #f1f5f9;
        color: #334155;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        font-size: 13px;
        transition: all 0.15s ease;
    }

    .broker-btn-call:hover {
        background: #e2e8f0;
        color: #0f172a;
    }

    /* Trust Section Clean */
    .agency-trust-wrap {
        max-width: 1140px;
        margin: 3.5rem auto 0;
        padding: 0 1rem;
    }

    .agency-trust-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 2.25rem 1.5rem;
        box-shadow: 0 2px 6px rgba(0,0,0,0.02);
    }

    .agency-trust-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1.5rem;
        margin-top: 1.75rem;
    }

    @media (min-width: 768px) {
        .agency-trust-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    .trust-col {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 1.25rem;
    }

    .trust-col-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        margin-bottom: 0.75rem;
    }
</style>
@endpush

@section('content')
<div class="agency-page-wrapper pb-16">

    <!-- ===== CLEAN LIGHT HERO SECTION ===== -->
    <section class="agency-hero-clean">
        <div class="agency-hero-container">
            
            <!-- Breadcrumbs -->
            <div style="display: flex; align-items: center; gap: 6px; font-size: 12px; color: #64748b; margin-bottom: 12px; font-weight: 600;">
                <a href="{{ route('home') }}" style="color: inherit; text-decoration: none;">Home</a>
                <span style="font-size: 9px; color: #94a3b8;">/</span>
                <span style="color: #0f172a; font-weight: 700;">Verified Agencies Directory</span>
                @if($activeCity)
                    <span style="font-size: 9px; color: #94a3b8;">/</span>
                    <span style="color: #059669; font-weight: 800;">{{ $activeCity }}</span>
                @endif
            </div>

            <!-- Title & Subtitle -->
            <div class="agency-pill-badge">
                <span class="agency-pill-dot"></span>
                <span>100% KYC &amp; License Verified Directory</span>
            </div>

            <h1 class="agency-main-title">
                Verified Real Estate Agencies <span class="agency-title-accent">&amp; Consultants</span>
            </h1>

            <p class="agency-subtext">
                Connect directly with trusted property consultants and authorized real estate agencies in {{ $activeCity ?: 'Indore & MP' }}. Zero contact unlock charges, authentic listings, and direct WhatsApp contact.
            </p>

            <!-- Live Stats Strip -->
            <div class="agency-stats-row">
                <div class="agency-stat-chip-clean">
                    <i class="fas fa-shield-halved" style="color: #059669;"></i>
                    <span><strong>{{ $totalAgenciesCount }}</strong> Verified Agencies</span>
                </div>
                <div class="agency-stat-chip-clean">
                    <i class="fas fa-house-circle-check" style="color: #0d9488;"></i>
                    <span><strong>{{ $totalBrokerProperties }}</strong> Active Properties</span>
                </div>
                <div class="agency-stat-chip-clean">
                    <i class="fa-brands fa-whatsapp" style="color: #10b981;"></i>
                    <span><strong>Zero Fee</strong> Direct WhatsApp Connect</span>
                </div>
            </div>

            <!-- Integrated Search Box -->
            <div class="agency-search-box">
                <form method="GET" action="{{ route('agencies.index') }}" class="agency-search-grid">
                    {{-- Keyword Input --}}
                    <div style="position: relative;">
                        <span style="position: absolute; left: 12px; top: 12px; color: #94a3b8; pointer-events: none; font-size: 13px;">
                            <i class="fas fa-magnifying-glass"></i>
                        </span>
                        <input type="text" name="q" value="{{ request('q') }}"
                               placeholder="Search agency, agent, locality or license..."
                               class="agency-input-field">
                    </div>

                    {{-- City Selector --}}
                    <div>
                        <select name="city" class="agency-select-field">
                            <option value="">All Cities</option>
                            @foreach($availableCities as $c)
                                <option value="{{ $c }}" {{ request('city') === $c ? 'selected' : '' }}>
                                    📍 {{ $c }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Sort Selector --}}
                    <div>
                        <select name="sort_by" class="agency-select-field">
                            <option value="popular" {{ request('sort_by') === 'popular' ? 'selected' : '' }}>⚡ Most Active</option>
                            <option value="rating" {{ request('sort_by') === 'rating' ? 'selected' : '' }}>⭐ Top Rated</option>
                            <option value="properties" {{ request('sort_by') === 'properties' ? 'selected' : '' }}>🏢 Most Listings</option>
                            <option value="name" {{ request('sort_by') === 'name' ? 'selected' : '' }}>🔤 Name (A-Z)</option>
                        </select>
                    </div>

                    {{-- Action Buttons --}}
                    <div style="display: flex; align-items: center; gap: 6px;">
                        <button type="submit" class="agency-search-btn-v2">
                            <i class="fas fa-search" style="font-size: 12px;"></i>
                            <span>Search</span>
                        </button>

                        @if(request()->filled('q') || request()->filled('city') || request()->filled('sort_by'))
                            <a href="{{ route('agencies.index') }}" class="agency-reset-btn-v2" title="Reset Filters">
                                <i class="fas fa-rotate-left"></i>
                            </a>
                        @endif
                    </div>
                </form>
            </div>

        </div>
    </section>

    <!-- ===== AGENCIES LISTING GRID ===== -->
    <main class="agency-cards-wrapper">
        
        <!-- Section Header -->
        <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 20px; padding-bottom: 14px; border-bottom: 1px solid #e2e8f0;">
            <div>
                <h2 style="font-size: 20px; font-weight: 900; color: #0f172a; margin: 0; display: flex; align-items: center; gap: 8px;">
                    <span>Verified Real Estate Partners</span>
                    <span style="font-size: 11px; padding: 2px 8px; border-radius: 9999px; background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; font-weight: 800;">
                        {{ $agencies->total() }} {{ Str::plural('Agency', $agencies->total()) }}
                    </span>
                </h2>
                <p style="font-size: 12.5px; color: #64748b; margin: 3px 0 0; font-weight: 500;">
                    Authentic property consultants with verified phone contacts and active portfolios.
                </p>
            </div>

            @if(request()->filled('city'))
                <span style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px; background: #f1f5f9; border-radius: 8px; font-size: 12px; font-weight: 700; color: #334155;">
                    <i class="fas fa-location-dot" style="color: #ef4444; font-size: 11px;"></i>
                    <span>City: {{ request('city') }}</span>
                    <a href="{{ route('agencies.index', request()->except('city')) }}" style="color: #94a3b8; text-decoration: none; margin-left: 2px;">
                        <i class="fas fa-xmark"></i>
                    </a>
                </span>
            @endif
        </div>

        @if($agencies->count() > 0)
            <div class="agency-grid-layout">
                @foreach($agencies as $agency)
                    @php
                        $agencyDisplayName = $agency->agency_name ?: ($agency->name . ' Real Estate');
                        $operatingCities = $agency->rooms ? $agency->rooms->pluck('city')->filter()->unique()->values() : collect();
                        $primaryCity = $operatingCities->first() ?: ($agency->city ?: 'Indore');
                        $hasListings = (int) ($agency->active_rooms_count ?? 0) > 0;
                        $rawPhone = trim((string) ($agency->phone ?? ''));
                        $digits = preg_replace('/\D+/', '', $rawPhone);
                        if (strlen($digits) === 10) $digits = '91' . $digits;
                        elseif (strlen($digits) === 11 && str_starts_with($digits, '0')) $digits = '91' . substr($digits, 1);
                        $waMsg = "Hello {$agencyDisplayName}! Maine aapki agency profile {$siteName} par dekhi hai. Mujhe rental properties ke baare mein jaankari chahiye.";
                        $waLink = !empty($digits) ? "https://wa.me/{$digits}?text=" . rawurlencode($waMsg) : null;
                    @endphp

                    <!-- Modern Agency Card -->
                    <div class="modern-broker-card">
                        <div>
                            <!-- Card Header: Avatar & Names -->
                            <div class="broker-card-top">
                                <div class="broker-avatar-box">
                                    @if($agency->avatar)
                                        <img src="{{ asset('storage/' . $agency->avatar) }}" alt="{{ $agencyDisplayName }}">
                                    @else
                                        <span>{{ strtoupper(substr($agencyDisplayName, 0, 1)) }}</span>
                                    @endif
                                    <span class="broker-verified-badge" title="Verified Broker">
                                        <i class="fas fa-check"></i>
                                    </span>
                                </div>

                                <div class="broker-info-col">
                                    <div class="broker-tags-strip">
                                        @if($agency->is_featured_agency)
                                            <span style="background: #fef3c7; color: #92400e; border: 1px solid #fde68a; padding: 2px 7px; border-radius: 6px; font-size: 10px; font-weight: 800;">
                                                <i class="fas fa-crown" style="font-size: 9px; color: #d97706;"></i> Featured
                                            </span>
                                        @endif
                                        <span class="broker-badge-emerald">
                                            <i class="fas fa-shield-halved" style="font-size: 9px;"></i> KYC Verified
                                        </span>
                                        @if($primaryCity)
                                            <span class="broker-badge-slate">
                                                <i class="fas fa-location-dot" style="color: #ef4444; font-size: 9px;"></i> {{ $primaryCity }}
                                            </span>
                                        @endif
                                    </div>

                                    <h3 class="broker-agency-title">
                                        <a href="{{ route('agency.show', $agency) }}" title="{{ $agencyDisplayName }}">
                                            {{ $agencyDisplayName }}
                                        </a>
                                    </h3>

                                    <p class="broker-agent-name">
                                        <i class="fas fa-user-tie" style="color: #059669; font-size: 11px;"></i>
                                        <span>{{ $agency->name }}</span>
                                        <span style="color: #cbd5e1;">•</span>
                                        <span style="color: #047857; font-weight: 700;">Authorized Partner</span>
                                    </p>
                                </div>
                            </div>

                            <!-- License if available -->
                            @if($agency->broker_license)
                                <div class="broker-license-pill">
                                    <i class="fas fa-certificate" style="color: #d97706;"></i>
                                    <span>Lic / RERA: {{ $agency->broker_license }}</span>
                                </div>
                            @endif

                            <!-- Address or tagline -->
                            <div class="broker-address-row">
                                <i class="fas fa-building" style="color: #94a3b8; font-size: 11px; flex-shrink: 0;"></i>
                                <span>{{ $agency->agency_address ?: 'Verified Local Real Estate Consultant · Indore & MP' }}</span>
                            </div>

                            <!-- 2 Metrics Boxes -->
                            <div class="broker-metrics-grid">
                                <div class="broker-metric-card">
                                    <span class="broker-metric-label">Active Portfolio</span>
                                    @if($hasListings)
                                        <span class="broker-metric-value">
                                            <i class="fas fa-house-chimney" style="color: #059669; font-size: 11px;"></i>
                                            <span>{{ $agency->active_rooms_count }} {{ Str::plural('Listing', $agency->active_rooms_count) }}</span>
                                        </span>
                                    @else
                                        <span class="broker-metric-value" style="color: #b45309; font-size: 12px;">
                                            <span style="width: 6px; height: 6px; border-radius: 50%; background: #f59e0b; display: inline-block;"></span>
                                            <span>New Partner</span>
                                        </span>
                                    @endif
                                </div>

                                <div class="broker-metric-card">
                                    <span class="broker-metric-label">Client Rating</span>
                                    <span class="broker-metric-value">
                                        <i class="fas fa-star" style="color: #f59e0b; font-size: 11px;"></i>
                                        <span>{{ number_format($agency->broker_rating ?: 5.0, 1) }}</span>
                                        <span style="font-size: 10px; color: #94a3b8; font-weight: 600;">({{ $agency->broker_reviews_count }})</span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Card Action Buttons -->
                        <div class="broker-actions-footer">
                            <a href="{{ route('agency.show', $agency) }}" class="broker-btn-primary">
                                <span>{{ $hasListings ? 'View Portfolio (' . $agency->active_rooms_count . ')' : 'View Profile' }}</span>
                                <i class="fas fa-arrow-right" style="font-size: 10px;"></i>
                            </a>

                            @if($waLink)
                                <a href="{{ $waLink }}" target="_blank" rel="noopener" class="broker-btn-wa" title="Chat on WhatsApp">
                                    <i class="fa-brands fa-whatsapp" style="font-size: 14px;"></i>
                                    <span>WhatsApp</span>
                                </a>
                            @endif

                            @if(!empty($rawPhone))
                                <a href="tel:{{ $rawPhone }}" class="broker-btn-call" title="Call Consultant">
                                    <i class="fas fa-phone-alt"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            @if($agencies->hasPages())
                <div style="margin-top: 2rem; display: flex; justify-content: center;">
                    {{ $agencies->links() }}
                </div>
            @endif
        @else
            <!-- Clean Empty State -->
            <div style="background: #ffffff; border: 1.5px solid #e2e8f0; border-radius: 20px; padding: 3rem 1.5rem; text-align: center; max-width: 480px; margin: 2rem auto;">
                <div style="width: 56px; height: 56px; border-radius: 16px; background: #ecfdf5; color: #059669; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; font-size: 24px;">
                    <i class="fas fa-building-circle-xmark"></i>
                </div>
                <h3 style="font-size: 17px; font-weight: 900; color: #0f172a; margin: 0 0 6px;">No Verified Agencies Found</h3>
                <p style="font-size: 13px; color: #64748b; margin: 0 0 1.25rem;">Try resetting your search query or selecting a different city.</p>
                <a href="{{ route('agencies.index') }}" class="agency-search-btn-v2" style="text-decoration: none;">
                    <i class="fas fa-rotate-left"></i>
                    <span>Reset All Filters</span>
                </a>
            </div>
        @endif

    </main>

    <!-- ===== TRUST SECTION ===== -->
    <section class="agency-trust-wrap">
        <div class="agency-trust-card">
            <div style="text-align: center; max-width: 540px; margin: 0 auto;">
                <span class="agency-pill-badge">
                    <i class="fas fa-shield-halved" style="color: #059669;"></i>
                    <span>Why Choose Verified Agencies</span>
                </span>
                <h3 style="font-size: 22px; font-weight: 900; color: #0f172a; margin: 0 0 6px;">Guaranteed Transparency &amp; Safety</h3>
                <p style="font-size: 13px; color: #64748b; margin: 0;">Connect directly with local experts without middlemen fees or paywalls.</p>
            </div>

            <div class="agency-trust-grid">
                <div class="trust-col">
                    <div class="trust-col-icon" style="background: #ecfdf5; color: #059669;">
                        <i class="fas fa-shield-halved"></i>
                    </div>
                    <h4 style="font-size: 14.5px; font-weight: 800; color: #0f172a; margin: 0 0 4px;">KYC &amp; Identity Checked</h4>
                    <p style="font-size: 12px; color: #64748b; margin: 0; line-height: 1.5;">Every consultant undergoes identity audits and RERA registration verification.</p>
                </div>

                <div class="trust-col">
                    <div class="trust-col-icon" style="background: #fffbeb; color: #d97706;">
                        <i class="fas fa-lock-open"></i>
                    </div>
                    <h4 style="font-size: 14.5px; font-weight: 800; color: #0f172a; margin: 0 0 4px;">Zero Unlock Paywalls</h4>
                    <p style="font-size: 12px; color: #64748b; margin: 0; line-height: 1.5;">Never pay coins or money to view phone numbers or chat with agents.</p>
                </div>

                <div class="trust-col">
                    <div class="trust-col-icon" style="background: #f0fdfa; color: #0d9488;">
                        <i class="fas fa-comments"></i>
                    </div>
                    <h4 style="font-size: 14.5px; font-weight: 800; color: #0f172a; margin: 0 0 4px;">Direct WhatsApp &amp; Visits</h4>
                    <p style="font-size: 12px; color: #64748b; margin: 0; line-height: 1.5;">Receive fresh site pictures, exact locations, and book physical property visits directly.</p>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection

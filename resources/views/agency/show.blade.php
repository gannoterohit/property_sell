@extends('layouts.public')

@php
    $agencyName = $user->agency_name ?: ($user->name . ' Real Estate');
    $siteName = \App\Models\Setting::get('website_name', 'RoomRental');
@endphp

@section('title', $agencyName . ' - Verified Real Estate Agency | ' . $siteName)
@section('description', 'Explore verified rental properties, flats and rooms listed by ' . $agencyName . ' in ' . ($activeCities->first() ?? $user->city ?? 'India') . '.')

@push('styles')
<style>
    /* ========================================================
       AGENCY PROFILE - PREMIUM LIGHT THEME (100% SELF-CONTAINED)
       ======================================================== */
    .agency-show-wrapper {
        background-color: #f8fafc;
        min-height: 100vh;
        color: #0f172a;
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
    }

    /* Crisp Light Executive Hero */
    .agency-hero {
        background: linear-gradient(180deg, #ffffff 0%, #f1f5f9 100%);
        border-bottom: 1px solid #e2e8f0;
        padding: 2rem 1rem 2.25rem;
    }

    .agency-container {
        max-width: 1140px;
        margin: 0 auto;
        padding: 0 1rem;
    }

    /* Breadcrumbs */
    .agency-breadcrumb {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        margin-bottom: 1.5rem;
    }

    .agency-breadcrumb a {
        color: #64748b;
        text-decoration: none;
        transition: color 0.2s ease;
    }

    .agency-breadcrumb a:hover {
        color: #059669;
    }

    .agency-breadcrumb-sep {
        color: #cbd5e1;
        font-size: 11px;
    }

    .agency-breadcrumb-current {
        color: #0f172a;
        font-weight: 700;
    }

    /* Profile Header Layout */
    .agency-header-flex {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    @media (min-width: 768px) {
        .agency-header-flex {
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
        }
    }

    .agency-identity-group {
        display: flex;
        align-items: center;
        gap: 1.25rem;
    }

    /* Avatar Box */
    .agency-avatar-frame {
        position: relative;
        width: 82px;
        height: 82px;
        border-radius: 20px;
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        color: #ffffff;
        font-size: 34px;
        font-weight: 900;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 10px 20px -5px rgba(5, 150, 105, 0.35);
        border: 3px solid #ffffff;
        flex-shrink: 0;
        overflow: visible;
    }

    .agency-avatar-img {
        width: 100%;
        height: 100%;
        border-radius: 17px;
        object-fit: cover;
    }

    .agency-verified-badge-icon {
        position: absolute;
        bottom: -4px;
        right: -4px;
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background-color: #10b981;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.15);
        border: 2.5px solid #ffffff;
    }

    /* Title & Meta */
    .agency-name-title {
        font-size: clamp(22px, 2.8vw, 30px);
        font-weight: 900;
        color: #0f172a;
        line-height: 1.2;
        letter-spacing: -0.02em;
        margin: 0;
    }

    .agency-badges-wrap {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        margin-top: 6px;
        margin-bottom: 8px;
    }

    .agency-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 10px;
        border-radius: 9999px;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .agency-status-pill.verified {
        background-color: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #047857;
    }

    .agency-status-pill.featured {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        border: 1px solid #fcd34d;
        color: #92400e;
    }

    .agency-meta-specs {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 14px;
        font-size: 12.5px;
        font-weight: 600;
        color: #475569;
    }

    .agency-meta-item {
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .agency-address-line {
        font-size: 12px;
        color: #64748b;
        margin-top: 5px;
        display: flex;
        align-items: flex-start;
        gap: 6px;
    }

    /* Action CTA Buttons */
    .agency-cta-group {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        width: 100%;
    }

    @media (min-width: 768px) {
        .agency-cta-group {
            width: auto;
            flex-shrink: 0;
        }
    }

    .btn-agency-whatsapp {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 18px;
        border-radius: 12px;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: #ffffff !important;
        font-size: 13px;
        font-weight: 800;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        transition: all 0.2s ease;
        flex: 1;
    }

    @media (min-width: 768px) {
        .btn-agency-whatsapp {
            flex: initial;
        }
    }

    .btn-agency-whatsapp:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(16, 185, 129, 0.4);
    }

    .btn-agency-call {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 10px 18px;
        border-radius: 12px;
        background: #ffffff;
        color: #0f172a !important;
        border: 1.5px solid #cbd5e1;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
        box-shadow: 0 1px 3px rgba(0,0,0,0.04);
        flex: 1;
    }

    @media (min-width: 768px) {
        .btn-agency-call {
            flex: initial;
        }
    }

    .btn-agency-call:hover {
        background: #f8fafc;
        border-color: #94a3b8;
        transform: translateY(-2px);
    }

    .btn-agency-share {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        color: #475569;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.2s ease;
        box-shadow: 0 1px 3px rgba(0,0,0,0.04);
        flex-shrink: 0;
    }

    .btn-agency-share:hover {
        background: #f8fafc;
        color: #0f172a;
        border-color: #94a3b8;
        transform: translateY(-2px);
    }

    /* 4 Stat Cards */
    .agency-stats-cards-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
        margin-top: 1.75rem;
        padding-top: 1.5rem;
        border-top: 1px solid #e2e8f0;
    }

    @media (min-width: 768px) {
        .agency-stats-cards-grid {
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
        }
    }

    .agency-stat-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px 16px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.03);
        transition: transform 0.2s ease, border-color 0.2s ease;
        text-decoration: none;
        color: inherit;
        display: block;
    }

    .agency-stat-card:hover {
        border-color: #cbd5e1;
        transform: translateY(-2px);
    }

    .agency-stat-card-label {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 4px;
        display: block;
    }

    .agency-stat-card-val {
        font-size: 16px;
        font-weight: 900;
        color: #0f172a;
        line-height: 1.2;
        display: block;
    }

    .agency-stat-card-val.emerald {
        color: #059669;
    }

    .agency-stat-card-val.amber {
        color: #d97706;
    }

    /* Section Subhead & Filters */
    .agency-section-header {
        display: flex;
        flex-direction: column;
        gap: 1rem;
        margin-top: 2rem;
        margin-bottom: 1.5rem;
    }

    @media (min-width: 768px) {
        .agency-section-header {
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
        }
    }

    .agency-section-title {
        font-size: clamp(20px, 2.5vw, 24px);
        font-weight: 900;
        color: #0f172a;
        margin: 0;
        letter-spacing: -0.01em;
    }

    .agency-section-subtitle {
        font-size: 13px;
        color: #64748b;
        margin-top: 3px;
        margin-bottom: 0;
    }

    /* Filter Tabs */
    .agency-filter-pills {
        display: flex;
        align-items: center;
        gap: 8px;
        overflow-x: auto;
        padding-bottom: 4px;
    }

    .filter-tab-pill {
        display: inline-flex;
        align-items: center;
        padding: 7px 14px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
        white-space: nowrap;
    }

    .filter-tab-pill.active {
        background-color: #059669;
        color: #ffffff !important;
        box-shadow: 0 2px 6px rgba(5, 150, 105, 0.25);
    }

    .filter-tab-pill.inactive {
        background-color: #ffffff;
        color: #475569 !important;
        border: 1px solid #e2e8f0;
    }

    .filter-tab-pill.inactive:hover {
        background-color: #f1f5f9;
        color: #0f172a !important;
    }

    /* Property Cards Grid */
    .agency-property-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 20px;
    }

    @media (min-width: 640px) {
        .agency-property-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (min-width: 1024px) {
        .agency-property-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    /* Property Card Modern */
    .prop-card-modern {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        box-shadow: 0 2px 6px rgba(0,0,0,0.03);
        transition: all 0.25s ease;
    }

    .prop-card-modern:hover {
        transform: translateY(-4px);
        box-shadow: 0 14px 28px -6px rgba(15, 23, 42, 0.09);
        border-color: #cbd5e1;
    }

    .prop-card-media {
        position: relative;
        height: 195px;
        background-color: #f1f5f9;
        overflow: hidden;
    }

    .prop-card-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .prop-card-modern:hover .prop-card-img {
        transform: scale(1.04);
    }

    .prop-badges-top-left {
        position: absolute;
        top: 10px;
        left: 10px;
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        z-index: 2;
    }

    .prop-badge-chip {
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .prop-badge-chip.sale {
        background-color: #7c3aed;
        color: #ffffff;
    }

    .prop-badge-chip.featured {
        background-color: #f59e0b;
        color: #ffffff;
    }

    .prop-badge-chip.type {
        background-color: rgba(15, 23, 42, 0.85);
        color: #ffffff;
        backdrop-filter: blur(4px);
    }

    .prop-price-tag {
        position: absolute;
        bottom: 10px;
        right: 10px;
        background: rgba(15, 23, 42, 0.9);
        backdrop-filter: blur(6px);
        color: #ffffff;
        padding: 5px 12px;
        border-radius: 10px;
        font-weight: 900;
        font-size: 15px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        z-index: 2;
    }

    .prop-price-tag .prop-price-unit {
        font-size: 11px;
        font-weight: 600;
        color: #cbd5e1;
    }

    /* Card Details */
    .prop-card-body {
        padding: 16px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .prop-card-title {
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.35;
        margin: 0 0 6px;
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .prop-card-title a {
        color: inherit;
        text-decoration: none;
        transition: color 0.2s ease;
    }

    .prop-card-title a:hover {
        color: #059669;
    }

    .prop-card-location {
        font-size: 12px;
        color: #64748b;
        display: flex;
        align-items: center;
        gap: 5px;
        margin-bottom: 12px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .prop-specs-row {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 6px;
        background: #f8fafc;
        border: 1px solid #f1f5f9;
        border-radius: 10px;
        padding: 8px 10px;
        text-align: center;
        margin-bottom: 10px;
    }

    .prop-spec-col {
        display: flex;
        flex-direction: column;
    }

    .prop-spec-label {
        font-size: 10px;
        font-weight: 700;
        color: #94a3b8;
        text-transform: uppercase;
    }

    .prop-spec-val {
        font-size: 12px;
        font-weight: 800;
        color: #334155;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .prop-fee-banner {
        background-color: #fffbeb;
        border: 1px solid #fef3c7;
        border-radius: 8px;
        padding: 6px 10px;
        font-size: 11.5px;
        font-weight: 700;
        color: #92400e;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 12px;
    }

    .prop-action-row {
        margin-top: auto;
        padding-top: 12px;
        border-top: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .btn-prop-view {
        flex: 1;
        text-align: center;
        padding: 8px 12px;
        border-radius: 10px;
        background-color: #0f172a;
        color: #ffffff !important;
        font-size: 12.5px;
        font-weight: 800;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .btn-prop-view:hover {
        background-color: #059669;
    }

    .btn-prop-wa {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background-color: #25D366;
        color: #ffffff !important;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        text-decoration: none;
        flex-shrink: 0;
        transition: transform 0.2s ease;
    }

    .btn-prop-wa:hover {
        transform: scale(1.06);
    }

    /* Reviews Container Card */
    .agency-reviews-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 24px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.03);
        margin-top: 3rem;
        margin-bottom: 2rem;
    }

    @media (min-width: 768px) {
        .agency-reviews-card {
            padding: 32px;
        }
    }

    .reviews-card-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding-bottom: 1.5rem;
        border-bottom: 1px solid #f1f5f9;
        margin-bottom: 1.75rem;
    }

    .reviews-card-title {
        font-size: clamp(20px, 2.4vw, 24px);
        font-weight: 900;
        color: #0f172a;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .reviews-grid-two-col {
        display: grid;
        grid-template-columns: 1fr;
        gap: 24px;
        align-items: start;
        margin-bottom: 2.25rem;
    }

    @media (min-width: 992px) {
        .reviews-grid-two-col {
            grid-template-columns: 5fr 7fr;
            gap: 32px;
        }
    }

    /* Rating Breakdown Box */
    .rating-summary-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
    }

    .rating-summary-flex {
        display: flex;
        align-items: center;
        gap: 18px;
        margin-bottom: 16px;
    }

    .rating-big-num {
        font-size: 44px;
        font-weight: 900;
        color: #0f172a;
        line-height: 1;
        letter-spacing: -0.03em;
    }

    .rating-bars-col {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 6px;
        border-left: 1px solid #e2e8f0;
        padding-left: 16px;
    }

    .rating-bar-row {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 11px;
    }

    .rating-bar-track {
        flex: 1;
        height: 7px;
        border-radius: 9999px;
        background: #e2e8f0;
        overflow: hidden;
    }

    .rating-bar-fill {
        height: 100%;
        background: linear-gradient(90deg, #f59e0b 0%, #fbbf24 100%);
        border-radius: 9999px;
    }

    /* Review Form Card */
    .review-action-panel {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.02);
    }

    .review-guest-banner {
        background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 100%);
        border: 1.5px solid #a7f3d0;
        border-radius: 16px;
        padding: 24px;
        text-align: center;
    }

    .btn-review-login {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 22px;
        border-radius: 12px;
        background: #0f172a;
        color: #ffffff !important;
        font-size: 13px;
        font-weight: 800;
        text-decoration: none;
        transition: all 0.2s ease;
        box-shadow: 0 4px 10px rgba(15, 23, 42, 0.15);
    }

    .btn-review-login:hover {
        background: #059669;
        transform: translateY(-2px);
    }

    /* Individual Review Cards */
    .single-review-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px 18px;
        margin-bottom: 12px;
        transition: border-color 0.2s ease;
    }

    .single-review-card:hover {
        border-color: #cbd5e1;
    }

    .review-author-avatar {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: linear-gradient(135deg, #059669 0%, #0f172a 100%);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        font-weight: 800;
        flex-shrink: 0;
        overflow: hidden;
    }

    .review-author-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Star Picker */
    .star-btn {
        background: none;
        border: none;
        padding: 0;
        cursor: pointer;
        line-height: 1;
        font-size: 26px;
        transition: transform 0.15s ease;
    }

    .star-btn:hover {
        transform: scale(1.15);
    }
</style>
@endpush

@section('content')
<div class="agency-show-wrapper">

    {{-- Top Executive Hero Section (Light & Bright) --}}
    <section class="agency-hero">
        <div class="agency-container">
            
            {{-- Breadcrumb --}}
            <nav class="agency-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span class="agency-breadcrumb-sep">/</span>
                <a href="{{ route('agencies.index') }}">Agencies</a>
                <span class="agency-breadcrumb-sep">/</span>
                <span class="agency-breadcrumb-current">{{ $agencyName }}</span>
            </nav>

            {{-- Main Header Profile Row --}}
            <div class="agency-header-flex">
                <div class="agency-identity-group">
                    {{-- Avatar --}}
                    <div class="agency-avatar-frame">
                        @if($user->avatar)
                            <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $agencyName }}" class="agency-avatar-img">
                        @else
                            {{ strtoupper(substr($agencyName, 0, 1)) }}
                        @endif
                        <span class="agency-verified-badge-icon" title="KYC Verified Agency">
                            <i class="fas fa-check"></i>
                        </span>
                    </div>

                    {{-- Name & Badges --}}
                    <div>
                        <div class="agency-badges-wrap">
                            <h1 class="agency-name-title">{{ $agencyName }}</h1>
                            <span class="agency-status-pill verified">
                                <i class="fas fa-shield-check"></i> Verified Agent
                            </span>
                            @if($user->is_featured_agency)
                                <span class="agency-status-pill featured">
                                    <i class="fas fa-crown"></i> Featured
                                </span>
                            @endif
                        </div>

                        <div class="agency-meta-specs">
                            <span class="agency-meta-item">
                                <i class="fas fa-user-tie text-emerald-600"></i>
                                <span>{{ $user->name }} (Primary Agent)</span>
                            </span>
                            @if($user->city)
                                <span class="agency-meta-item">
                                    <i class="fas fa-location-dot text-rose-500"></i>
                                    <span>{{ $user->city }}</span>
                                </span>
                            @endif
                            @if($user->broker_license)
                                <span class="agency-meta-item">
                                    <i class="fas fa-id-card text-amber-500"></i>
                                    <span>RERA: {{ $user->broker_license }}</span>
                                </span>
                            @endif
                            @if($user->agency_gst)
                                <span class="agency-meta-item">
                                    <i class="fas fa-file-invoice text-slate-400"></i>
                                    <span>GST: {{ $user->agency_gst }}</span>
                                </span>
                            @endif
                        </div>

                        @if($user->agency_address)
                            <div class="agency-address-line">
                                <i class="fas fa-building text-emerald-600 mt-0.5"></i>
                                <span>{{ $user->agency_address }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- CTAs --}}
                <div class="agency-cta-group">
                    @if(!empty($rawPhone))
                        <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn-agency-whatsapp">
                            <i class="fa-brands fa-whatsapp text-lg"></i>
                            <span>Chat on WhatsApp</span>
                        </a>

                        <a href="tel:{{ $rawPhone }}" class="btn-agency-call">
                            <i class="fas fa-phone-alt text-xs text-emerald-600"></i>
                            <span>Call Agency</span>
                        </a>
                    @endif

                    <button type="button" onclick="shareAgencyProfile()" class="btn-agency-share" title="Share Profile Link">
                        <i class="fas fa-share-nodes"></i>
                    </button>
                </div>
            </div>

            {{-- 4 Modern Clean Stat Cards --}}
            <div class="agency-stats-cards-grid">
                <div class="agency-stat-card">
                    <span class="agency-stat-card-label">Active Listings</span>
                    <span class="agency-stat-card-val">{{ $totalListingsCount }} Properties</span>
                </div>

                <div class="agency-stat-card">
                    <span class="agency-stat-card-label">Areas Covered</span>
                    <span class="agency-stat-card-val truncate" title="{{ $activeCities->implode(', ') ?: ($user->city ?? 'All Localities') }}">
                        {{ $activeCities->implode(', ') ?: ($user->city ?? 'All Localities') }}
                    </span>
                </div>

                <div class="agency-stat-card">
                    <span class="agency-stat-card-label">Verified Partner</span>
                    <span class="agency-stat-card-val emerald">
                        <i class="fas fa-shield-halved mr-1"></i>KYC Approved
                    </span>
                </div>

                <a href="#reviews-section" class="agency-stat-card">
                    <span class="agency-stat-card-label">Client Trust Rating</span>
                    <span class="agency-stat-card-val amber" style="display: flex; align-items: center; gap: 5px;">
                        <i class="fas fa-star text-amber-500 text-sm"></i>
                        <span>{{ number_format($avgRating, 1) }}</span>
                        <span style="font-size: 11px; color: #64748b; font-weight: 600;">({{ $totalReviewsCount }} {{ Str::plural('Review', $totalReviewsCount) }})</span>
                    </span>
                </a>
            </div>

        </div>
    </section>

    {{-- Properties Managed Section --}}
    <section class="agency-container">
        
        <div class="agency-section-header">
            <div>
                <h2 class="agency-section-title">Properties Managed by {{ $agencyName }}</h2>
                <p class="agency-section-subtitle">Contact this agent directly for site visits, photos, and deal finalization.</p>
            </div>

            {{-- Filter Pills --}}
            <div class="agency-filter-pills">
                <a href="{{ route('agency.show', ['user' => $user->id]) }}"
                   class="filter-tab-pill {{ !request('sort_by') ? 'active' : 'inactive' }}">
                    Featured
                </a>
                <a href="{{ route('agency.show', ['user' => $user->id, 'sort_by' => 'rent_asc']) }}"
                   class="filter-tab-pill {{ request('sort_by') === 'rent_asc' ? 'active' : 'inactive' }}">
                    Price: Low to High
                </a>
                <a href="{{ route('agency.show', ['user' => $user->id, 'sort_by' => 'rent_desc']) }}"
                   class="filter-tab-pill {{ request('sort_by') === 'rent_desc' ? 'active' : 'inactive' }}">
                    Price: High to Low
                </a>
            </div>
        </div>

        @if($properties->count() > 0)
            <div class="agency-property-grid">
                @foreach($properties as $room)
                    <div class="prop-card-modern">
                        {{-- Image & Badges --}}
                        <div class="prop-card-media">
                            <img src="{{ $room->photo_url }}"
                                 alt="{{ $room->title }}"
                                 class="prop-card-img"
                                 loading="lazy"
                                 onerror="this.src='{{ asset('assets/images/default-room.svg') }}'">

                            <div class="prop-badges-top-left">
                                @if($room->isForSell())
                                    <span class="prop-badge-chip sale">For Sale</span>
                                @endif
                                @if($room->is_featured)
                                    <span class="prop-badge-chip featured"><i class="fas fa-star text-[9px] mr-0.5"></i>Featured</span>
                                @endif
                                <span class="prop-badge-chip type">{{ $room->roomTypeLabel() }}</span>
                            </div>

                            <div class="prop-price-tag">
                                @if($room->isForSell())
                                    <span style="color: #d8b4fe;">{{ $room->displayPrice() }}</span>
                                @else
                                    <span>₹{{ number_format($room->rent) }}</span>
                                    <span class="prop-price-unit">/mo</span>
                                @endif
                            </div>
                        </div>

                        {{-- Body --}}
                        <div class="prop-card-body">
                            <h3 class="prop-card-title">
                                <a href="{{ route('rooms.show', $room) }}">{{ $room->title }}</a>
                            </h3>

                            <div class="prop-card-location">
                                <i class="fas fa-location-dot text-rose-500 text-xs"></i>
                                <span>{{ $room->address ? $room->address . ', ' : '' }}{{ $room->city }}</span>
                            </div>

                            {{-- 3-Col Specs --}}
                            <div class="prop-specs-row">
                                <div class="prop-spec-col">
                                    <span class="prop-spec-label">Furnishing</span>
                                    <span class="prop-spec-val capitalize">{{ $room->furnishingTypeLabel() }}</span>
                                </div>
                                <div class="prop-spec-col">
                                    <span class="prop-spec-label">For</span>
                                    <span class="prop-spec-val capitalize">{{ $room->tenantTypeLabel() }}</span>
                                </div>
                                <div class="prop-spec-col">
                                    <span class="prop-spec-label">Area</span>
                                    <span class="prop-spec-val">{{ $room->area_sqft ? number_format((float)$room->area_sqft) . ' sqft' : 'Std' }}</span>
                                </div>
                            </div>

                            @if($room->broker_fee)
                                <div class="prop-fee-banner">
                                    <span>Brokerage Fee:</span>
                                    <span style="font-weight: 900; color: #78350f;">₹{{ number_format($room->broker_fee) }}</span>
                                </div>
                            @endif

                            {{-- Actions --}}
                            <div class="prop-action-row">
                                <a href="{{ route('rooms.show', $room) }}" class="btn-prop-view">
                                    View Room
                                </a>

                                @if(!empty($rawPhone))
                                    @php
                                        $roomDigits = $digits ?? preg_replace('/\D+/', '', $rawPhone);
                                        $roomWaMsg = "Hello {$agencyName}! Maine aapka room '{$room->title}' {$siteName} par dekha. Kya ye abhi available hai? " . route('rooms.show', $room);
                                        $roomWaLink = "https://wa.me/{$roomDigits}?text=" . rawurlencode($roomWaMsg);
                                    @endphp
                                    <a href="{{ $roomWaLink }}" target="_blank" rel="noopener" class="btn-prop-wa" title="Chat on WhatsApp about this room">
                                        <i class="fa-brands fa-whatsapp"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if($properties->hasPages())
                <div style="margin-top: 2rem;">
                    {{ $properties->links() }}
                </div>
            @endif
        @else
            <div style="background: #ffffff; border: 1.5px dashed #cbd5e1; border-radius: 18px; padding: 48px 24px; text-align: center; max-width: 480px; margin: 0 auto;">
                <div style="width: 60px; height: 60px; border-radius: 50%; background: #f1f5f9; color: #94a3b8; display: flex; align-items: center; justify-content: center; font-size: 24px; margin: 0 auto 16px;">
                    <i class="fas fa-building-circle-xmark"></i>
                </div>
                <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">No Active Properties Available</h3>
                <p style="font-size: 13px; color: #64748b; margin: 0 0 18px;">All properties currently managed by this agency are either rented out or under lease.</p>
                <a href="{{ route('rooms.index') }}" style="display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px; border-radius: 12px; background: #0f172a; color: #ffffff; font-size: 12.5px; font-weight: 700; text-decoration: none;">
                    Browse All Properties
                </a>
            </div>
        @endif

        {{-- Ratings & Client Reviews Section --}}
        <div id="reviews-section" class="agency-reviews-card">
            
            @if(session('success'))
                <div style="margin-bottom: 1.5rem; padding: 14px 18px; border-radius: 12px; background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; font-size: 13px; font-weight: 700; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-circle-check text-emerald-600 text-lg"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div style="margin-bottom: 1.5rem; padding: 14px 18px; border-radius: 12px; background: #fff1f2; border: 1px solid #fecdd3; color: #9f1239; font-size: 13px; font-weight: 700; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-circle-exclamation text-rose-600 text-lg"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <div class="reviews-card-head">
                <div>
                    <h2 class="reviews-card-title">
                        <span>Ratings & Client Reviews</span>
                        <span style="font-size: 13px; font-weight: 800; padding: 3px 10px; border-radius: 9999px; background: #fef3c7; color: #92400e; border: 1px solid #fde68a;">
                            ★ {{ number_format($avgRating, 1) }}
                        </span>
                    </h2>
                    <p style="font-size: 13px; color: #64748b; margin: 4px 0 0;">Authentic feedback from verified tenants and property seekers.</p>
                </div>

                <div style="font-size: 12px; font-weight: 700; color: #059669; display: flex; align-items: center; gap: 6px;">
                    <i class="fas fa-shield-check"></i>
                    <span>Verified Reviews System</span>
                </div>
            </div>

            {{-- Breakdown & Review Form Grid --}}
            <div class="reviews-grid-two-col">
                {{-- Left: Rating Breakdown --}}
                <div class="rating-summary-box">
                    <div class="rating-summary-flex">
                        <div style="text-align: center; flex-shrink: 0;">
                            <span class="rating-big-num">{{ number_format($avgRating, 1) }}</span>
                            <div style="color: #f59e0b; font-size: 14px; margin: 4px 0;">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= floor($avgRating))
                                        <i class="fas fa-star"></i>
                                    @elseif($i - 0.5 <= $avgRating)
                                        <i class="fas fa-star-half-stroke"></i>
                                    @else
                                        <i class="far fa-star" style="color: #cbd5e1;"></i>
                                    @endif
                                @endfor
                            </div>
                            <span style="font-size: 11px; font-weight: 700; color: #64748b;">
                                {{ $totalReviewsCount }} {{ Str::plural('Review', $totalReviewsCount) }}
                            </span>
                        </div>

                        <div class="rating-bars-col">
                            @foreach([5, 4, 3, 2, 1] as $star)
                                @php
                                    $count = $ratingCounts[$star] ?? 0;
                                    $pct = $totalReviewsCount > 0 ? round(($count / $totalReviewsCount) * 100) : 0;
                                @endphp
                                <div class="rating-bar-row">
                                    <span style="width: 26px; font-weight: 700; color: #475569;">{{ $star }} ★</span>
                                    <div class="rating-bar-track">
                                        <div class="rating-bar-fill" style="width: {{ $pct }}%;"></div>
                                    </div>
                                    <span style="width: 20px; font-weight: 700; color: #94a3b8; text-align: right;">{{ $count }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div style="padding-top: 14px; border-top: 1px solid #e2e8f0; font-size: 11.5px; color: #64748b; display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-circle-info text-emerald-600"></i>
                        <span>Reviews are actively verified to ensure unbiased ratings.</span>
                    </div>
                </div>

                {{-- Right: Submit Review Form / Login CTA --}}
                <div>
                    @auth
                        @if(auth()->id() === $user->id)
                            <div style="padding: 24px; border-radius: 16px; background: #f8fafc; border: 1px solid #e2e8f0; text-align: center;">
                                <i class="fas fa-user-shield" style="font-size: 28px; color: #94a3b8; margin-bottom: 8px;"></i>
                                <h4 style="font-size: 14px; font-weight: 800; color: #0f172a; margin: 0 0 4px;">Agency Owner Notice</h4>
                                <p style="font-size: 12px; color: #64748b; margin: 0;">You are viewing your own agency profile. You cannot review your own business.</p>
                            </div>
                        @else
                            <div class="review-action-panel">
                                <form action="{{ route('agency.review.store', $user) }}" method="POST" id="agency-review-form">
                                    @csrf
                                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px;">
                                        <h3 style="font-size: 15px; font-weight: 900; color: #0f172a; margin: 0;">
                                            {{ $userExistingReview ? 'Update Your Review' : 'Rate & Review this Agency' }}
                                        </h3>
                                        @if($userExistingReview)
                                            <span style="font-size: 11px; font-weight: 800; padding: 2px 8px; border-radius: 6px; background: #eff6ff; color: #1d4ed8;">
                                                Previously Reviewed
                                            </span>
                                        @endif
                                    </div>

                                    {{-- Star Picker --}}
                                    <div style="margin-bottom: 14px;">
                                        <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px;">
                                            Select Rating <span style="color: #ef4444;">*</span>
                                        </label>
                                        <div style="display: flex; align-items: center; gap: 8px;" id="star-rating-picker">
                                            @php $currentRating = old('rating', $userExistingReview->rating ?? 5); @endphp
                                            <input type="hidden" name="rating" id="review-rating-input" value="{{ $currentRating }}">
                                            <div style="display: flex; align-items: center; gap: 4px;">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <button type="button" class="star-btn {{ $i <= $currentRating ? 'text-amber-400' : 'text-slate-300' }}" data-value="{{ $i }}" title="{{ $i }} Star{{ $i > 1 ? 's' : '' }}" style="color: {{ $i <= $currentRating ? '#f59e0b' : '#cbd5e1' }};">
                                                        ★
                                                    </button>
                                                @endfor
                                            </div>
                                            <span id="rating-label-text" style="font-size: 12px; font-weight: 800; color: #334155; margin-left: 8px;">
                                                {{ $currentRating }} out of 5 Stars
                                            </span>
                                        </div>
                                        @error('rating')
                                            <p style="font-size: 11px; color: #ef4444; margin-top: 4px;">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    {{-- Comment Textarea --}}
                                    <div style="margin-bottom: 14px;">
                                        <label for="review-comment" style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px;">
                                            Your Experience / Feedback <span style="font-weight: 400; color: #94a3b8;">(Optional)</span>
                                        </label>
                                        <textarea name="comment" id="review-comment" rows="3" maxlength="1000"
                                                  placeholder="Share how prompt they were, broker fee clarity, property visit experience..."
                                                  style="width: 100%; border: 1.5px solid #cbd5e1; border-radius: 12px; font-size: 13px; padding: 10px 12px; box-sizing: border-box; outline: none; font-family: inherit;">{{ old('comment', $userExistingReview->comment ?? '') }}</textarea>
                                        @error('comment')
                                            <p style="font-size: 11px; color: #ef4444; margin-top: 4px;">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div style="display: flex; align-items: center; justify-content: space-between; padding-top: 4px;">
                                        <span style="font-size: 11px; color: #94a3b8;">Reviews are published publicly.</span>
                                        <button type="submit"
                                                style="display: inline-flex; align-items: center; gap: 7px; padding: 9px 20px; border-radius: 10px; background: #059669; color: #ffffff; font-size: 12.5px; font-weight: 800; border: none; cursor: pointer; box-shadow: 0 4px 10px rgba(5, 150, 105, 0.25);">
                                            <i class="fas fa-paper-plane text-xs"></i>
                                            <span>{{ $userExistingReview ? 'Update Review' : 'Post Review' }}</span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        @endif
                    @else
                        <div class="review-guest-banner">
                            <div style="width: 48px; height: 48px; border-radius: 14px; background: #059669; color: #ffffff; display: flex; align-items: center; justify-content: center; font-size: 20px; margin: 0 auto 12px; box-shadow: 0 4px 10px rgba(5, 150, 105, 0.3);">
                                <i class="fas fa-star"></i>
                            </div>
                            <h4 style="font-size: 16px; font-weight: 900; color: #0f172a; margin: 0 0 6px;">Rented or Visited with {{ $agencyName }}?</h4>
                            <p style="font-size: 12.5px; color: #475569; max-width: 420px; margin: 0 auto 18px; line-height: 1.5;">
                                Log in to share your genuine feedback, site visit experience, and rate this agency to help other tenants.
                            </p>
                            <a href="{{ route('login') }}" class="btn-review-login">
                                <i class="fas fa-right-to-bracket text-xs"></i>
                                <span>Log In to Leave a Review</span>
                            </a>
                        </div>
                    @endauth
                </div>
            </div>

            {{-- Recent Reviews List --}}
            <div style="padding-top: 1.5rem; border-top: 1px solid #f1f5f9;">
                <h3 style="font-size: 15px; font-weight: 900; color: #0f172a; margin: 0 0 14px; display: flex; align-items: center; justify-content: space-between;">
                    <span>Recent Client Reviews ({{ $totalReviewsCount }})</span>
                </h3>

                @if($recentReviews->count() > 0)
                    <div>
                        @foreach($recentReviews as $rev)
                            <div class="single-review-card">
                                <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 8px;">
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <div class="review-author-avatar">
                                            @if($rev->user && $rev->user->avatar)
                                                <img src="{{ asset('storage/' . $rev->user->avatar) }}" alt="{{ $rev->user->name }}" class="review-author-img">
                                            @else
                                                {{ strtoupper(substr($rev->user->name ?? 'User', 0, 1)) }}
                                            @endif
                                        </div>
                                        <div>
                                            <div style="display: flex; align-items: center; gap: 8px;">
                                                <span style="font-size: 13.5px; font-weight: 800; color: #0f172a;">{{ $rev->user->name ?? 'Verified Tenant' }}</span>
                                                <span style="font-size: 10px; font-weight: 800; color: #059669; background: #ecfdf5; border: 1px solid #a7f3d0; padding: 1px 6px; border-radius: 4px;">
                                                    <i class="fas fa-check-circle" style="font-size: 9px; margin-right: 2px;"></i> Verified
                                                </span>
                                            </div>
                                            <span style="font-size: 11px; color: #94a3b8;">{{ $rev->created_at ? $rev->created_at->diffForHumans() : 'Recently' }}</span>
                                        </div>
                                    </div>

                                    <div style="display: flex; align-items: center; gap: 3px; color: #f59e0b; font-size: 13px;">
                                        @for($s = 1; $s <= 5; $s++)
                                            <i class="{{ $s <= $rev->rating ? 'fas' : 'far' }} fa-star" style="color: {{ $s <= $rev->rating ? '#f59e0b' : '#cbd5e1' }};"></i>
                                        @endfor
                                        <span style="font-size: 12px; font-weight: 900; color: #0f172a; margin-left: 4px;">{{ $rev->rating }}.0</span>
                                    </div>
                                </div>

                                @if($rev->comment)
                                    <p style="font-size: 13px; color: #334155; line-height: 1.55; margin: 10px 0 0; padding-left: 50px;">
                                        "{{ $rev->comment }}"
                                    </p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div style="text-align: center; padding: 32px 16px; background: #f8fafc; border: 1px dashed #e2e8f0; border-radius: 14px;">
                        <i class="fas fa-comment-dots" style="font-size: 28px; color: #cbd5e1; margin-bottom: 8px;"></i>
                        <h4 style="font-size: 14px; font-weight: 800; color: #475569; margin: 0 0 4px;">No client reviews yet</h4>
                        <p style="font-size: 12px; color: #94a3b8; margin: 0 auto; max-width: 360px;">Be the first client or tenant to rate {{ $agencyName }} and share your feedback!</p>
                    </div>
                @endif
            </div>

        </div>
    </section>

    {{-- Floating Toast Notification --}}
    <div id="agency-toast" style="position: fixed; bottom: 24px; left: 50%; transform: translate(-50%, 16px); z-index: 9999; transition: all 0.3s ease; opacity: 0; pointer-events: none;">
        <div style="display: flex; align-items: center; gap: 10px; padding: 12px 20px; border-radius: 14px; background: #0f172a; color: #ffffff; box-shadow: 0 10px 25px rgba(0,0,0,0.25); font-size: 12px; font-weight: 700;">
            <span style="width: 20px; height: 20px; border-radius: 50%; background: #10b981; color: #ffffff; display: flex; align-items: center; justify-content: center; font-size: 10px;">
                <i class="fas fa-check"></i>
            </span>
            <span id="agency-toast-msg">Link copied to clipboard!</span>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var starBtns = document.querySelectorAll('.star-btn');
    var ratingInput = document.getElementById('review-rating-input');
    var ratingLabel = document.getElementById('rating-label-text');

    if (starBtns.length && ratingInput) {
        function updateStars(val) {
            starBtns.forEach(function(btn) {
                var btnVal = parseInt(btn.getAttribute('data-value'));
                if (btnVal <= val) {
                    btn.style.color = '#f59e0b';
                } else {
                    btn.style.color = '#cbd5e1';
                }
            });
            if (ratingLabel) {
                ratingLabel.textContent = val + ' out of 5 Stars';
            }
        }

        starBtns.forEach(function(btn) {
            btn.addEventListener('click', function() {
                var val = parseInt(this.getAttribute('data-value'));
                ratingInput.value = val;
                updateStars(val);
            });
            btn.addEventListener('mouseenter', function() {
                var val = parseInt(this.getAttribute('data-value'));
                updateStars(val);
            });
        });

        var pickerContainer = document.getElementById('star-rating-picker');
        if (pickerContainer) {
            pickerContainer.addEventListener('mouseleave', function() {
                var currentVal = parseInt(ratingInput.value) || 5;
                updateStars(currentVal);
            });
        }
    }
});

function shareAgencyProfile() {
    var shareUrl = window.location.href;
    var shareTitle = @json($agencyName . ' - Verified Agency Profile');
    var shareText = @json('Explore verified rental properties managed by ' . $agencyName . ' on ' . $siteName . ': ');

    if (navigator.share) {
        navigator.share({
            title: shareTitle,
            text: shareText,
            url: shareUrl
        }).catch(function(e) {
            if (e.name !== 'AbortError') {
                copyAgencyLink(shareUrl);
            }
        });
    } else {
        copyAgencyLink(shareUrl);
    }
}

function copyAgencyLink(url) {
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(url).then(function() {
            showAgencyToast('Agency profile link copied to clipboard!');
        });
    } else {
        var tempInput = document.createElement('input');
        tempInput.value = url;
        document.body.appendChild(tempInput);
        tempInput.select();
        document.execCommand('copy');
        document.body.removeChild(tempInput);
        showAgencyToast('Agency profile link copied to clipboard!');
    }
}

function showAgencyToast(msg) {
    var toast = document.getElementById('agency-toast');
    var toastMsg = document.getElementById('agency-toast-msg');
    if (!toast || !toastMsg) return;
    toastMsg.textContent = msg;
    toast.style.opacity = '1';
    toast.style.pointerEvents = 'auto';
    toast.style.transform = 'translate(-50%, 0)';
    setTimeout(function() {
        toast.style.opacity = '0';
        toast.style.pointerEvents = 'none';
        toast.style.transform = 'translate(-50%, 16px)';
    }, 2800);
}
</script>
@endsection

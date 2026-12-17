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
       AGENCY PROFILE SHOWCASE - ULTRA-MODERN PREMIUM DESIGN
       ======================================================== */
    :root {
        --ag-primary: #059669;
        --ag-primary-dark: #047857;
        --ag-primary-light: #ecfdf5;
        --ag-dark: #0f172a;
        --ag-slate: #1e293b;
        --ag-border: #e2e8f0;
        --ag-wa: #25D366;
    }

    .ag-show-wrapper {
        background-color: #f8fafc;
        min-height: 100vh;
        color: var(--ag-dark);
        font-family: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif;
    }

    /* Executive Architectural Banner */
    .ag-cover-banner {
        position: relative;
        background: linear-gradient(135deg, #0b1329 0%, #0f172a 45%, #064e3b 100%);
        color: #ffffff;
        padding: 2.25rem 1rem 5.5rem;
        overflow: hidden;
    }

    .ag-cover-banner::before {
        content: '';
        position: absolute;
        inset: 0;
        background-image: 
            radial-gradient(circle at 10% 20%, rgba(16, 185, 129, 0.2) 0%, transparent 40%),
            radial-gradient(circle at 90% 80%, rgba(56, 189, 248, 0.15) 0%, transparent 45%);
        pointer-events: none;
    }

    .ag-cover-pattern {
        position: absolute;
        inset: 0;
        opacity: 0.05;
        background-image: radial-gradient(#ffffff 1px, transparent 1px);
        background-size: 24px 24px;
        pointer-events: none;
    }

    .ag-container {
        width: 100%;
        max-width: 1440px;
        margin: 0 auto;
        padding: 0 1rem;
        position: relative;
        z-index: 2;
    }
    @media (min-width: 1600px) {
        .ag-container { max-width: 1600px; }
    }
    @media (max-width: 1366px) {
        .ag-container { max-width: 1200px; }
    }

    /* Breadcrumbs */
    .ag-breadcrumb-nav {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12.5px;
        font-weight: 600;
        color: #94a3b8;
        margin-bottom: 1.5rem;
    }

    .ag-breadcrumb-nav a {
        color: #cbd5e1;
        text-decoration: none;
        transition: color 0.2s;
    }

    .ag-breadcrumb-nav a:hover {
        color: #34d399;
    }

    .ag-breadcrumb-sep {
        color: #64748b;
        font-size: 10px;
    }

    /* Floating Executive Profile Card */
    .ag-profile-card {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 24px;
        padding: 28px;
        margin-top: -3.5rem;
        box-shadow: 0 20px 40px -15px rgba(15, 23, 42, 0.12), 0 0 0 1px rgba(15, 23, 42, 0.04);
        position: relative;
        z-index: 10;
        margin-bottom: 2rem;
    }

    .ag-profile-top-row {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    @media (min-width: 768px) {
        .ag-profile-top-row {
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
        }
    }

    .ag-profile-identity {
        display: flex;
        align-items: flex-start;
        gap: 20px;
    }

    /* Avatar Frame */
    .ag-profile-avatar-frame {
        position: relative;
        width: 90px;
        height: 90px;
        border-radius: 22px;
        background: linear-gradient(135deg, #059669 0%, #0f172a 100%);
        color: #ffffff;
        font-size: 38px;
        font-weight: 900;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 10px 25px -5px rgba(5, 150, 105, 0.4);
        border: 3.5px solid #ffffff;
        flex-shrink: 0;
    }

    .ag-profile-avatar-img {
        width: 100%;
        height: 100%;
        border-radius: 19px;
        object-fit: cover;
    }

    .ag-profile-verified-badge {
        position: absolute;
        bottom: -5px;
        right: -5px;
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background-color: #10b981;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        border: 2.5px solid #ffffff;
        box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    }

    /* Agency Info */
    .ag-profile-info {
        flex: 1;
        min-width: 0;
    }

    .ag-profile-title-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        margin-bottom: 6px;
    }

    .ag-profile-name {
        font-size: clamp(22px, 2.8vw, 32px);
        font-weight: 900;
        color: #0f172a;
        line-height: 1.2;
        letter-spacing: -0.02em;
        margin: 0;
    }

    .ag-badge-verified {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #ecfdf5;
        color: #047857;
        border: 1px solid #a7f3d0;
        padding: 4px 10px;
        border-radius: 9999px;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .ag-badge-featured {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
        padding: 4px 10px;
        border-radius: 9999px;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .ag-meta-specs-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 12px;
        font-size: 13px;
        color: #475569;
        margin-bottom: 8px;
    }

    .ag-spec-item {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-weight: 600;
    }

    .ag-rera-tag {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #fffbeb;
        border: 1px solid #fef3c7;
        color: #b45309;
        font-size: 11.5px;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 6px;
    }

    .ag-profile-address {
        font-size: 12.5px;
        color: #64748b;
        display: flex;
        align-items: center;
        gap: 6px;
        line-height: 1.4;
    }

    /* Profile CTAs */
    .ag-profile-ctas {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .ag-btn-main-wa {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 22px;
        border-radius: 14px;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: #ffffff !important;
        font-size: 13.5px;
        font-weight: 800;
        text-decoration: none;
        transition: all 0.25s ease;
        box-shadow: 0 4px 14px rgba(16, 185, 129, 0.35);
    }

    .ag-btn-main-wa:hover {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(16, 185, 129, 0.45);
    }

    .ag-btn-main-call {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 20px;
        border-radius: 14px;
        background: #ffffff;
        color: #0f172a !important;
        border: 1.5px solid #e2e8f0;
        font-size: 13.5px;
        font-weight: 800;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .ag-btn-main-call:hover {
        border-color: #059669;
        color: #059669 !important;
        background: #f8fafc;
    }

    .ag-btn-share {
        width: 44px;
        height: 44px;
        border-radius: 14px;
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #e2e8f0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.2s;
    }

    .ag-btn-share:hover {
        background: #e2e8f0;
        color: #0f172a;
    }

    /* 4 Stat Metric Cards Strip */
    .ag-stats-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
        margin-top: 24px;
        padding-top: 20px;
        border-top: 1px solid #f1f5f9;
    }

    @media (min-width: 768px) {
        .ag-stats-grid {
            grid-template-columns: repeat(4, 1fr);
        }
    }

    .ag-stat-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 14px 18px;
        display: flex;
        flex-direction: column;
        text-decoration: none;
        transition: all 0.2s;
    }

    .ag-stat-box:hover {
        border-color: #cbd5e1;
        background: #ffffff;
        transform: translateY(-2px);
    }

    .ag-stat-box-lbl {
        font-size: 11px;
        font-weight: 700;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 4px;
    }

    .ag-stat-box-val {
        font-size: 16px;
        font-weight: 900;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    /* Section Header & Toolbar */
    .ag-sec-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        margin-bottom: 22px;
    }

    .ag-sec-title {
        font-size: 21px;
        font-weight: 900;
        color: #0f172a;
        margin: 0;
    }

    .ag-sec-subtitle {
        font-size: 13px;
        color: #64748b;
        margin: 4px 0 0;
    }

    /* Filter Pills */
    .ag-filter-tabs {
        display: flex;
        align-items: center;
        gap: 8px;
        overflow-x: auto;
        padding-bottom: 4px;
    }

    .ag-tab-pill {
        padding: 7px 16px;
        border-radius: 9999px;
        font-size: 12.5px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
        white-space: nowrap;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #475569;
    }

    .ag-tab-pill:hover {
        background: #f1f5f9;
        color: #0f172a;
    }

    .ag-tab-pill.active {
        background: #0f172a;
        color: #ffffff;
        border-color: #0f172a;
    }

    /* Property Cards Grid */
    .ag-property-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 22px;
        margin-bottom: 2.5rem;
    }

    @media (min-width: 640px) {
        .ag-property-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (min-width: 1024px) {
        .ag-property-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    /* Modern Property Card */
    .ag-prop-card {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 20px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        box-shadow: 0 4px 15px -3px rgba(15, 23, 42, 0.04);
    }

    .ag-prop-card:hover {
        transform: translateY(-4px);
        border-color: #cbd5e1;
        box-shadow: 0 16px 30px -8px rgba(15, 23, 42, 0.1);
    }

    /* Card Media */
    .ag-prop-media {
        position: relative;
        aspect-ratio: 16 / 10;
        background-color: #e2e8f0;
        overflow: hidden;
    }

    .ag-prop-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }

    .ag-prop-card:hover .ag-prop-img {
        transform: scale(1.05);
    }

    .ag-prop-badges-strip {
        position: absolute;
        top: 10px;
        left: 10px;
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        z-index: 2;
    }

    .ag-prop-badge {
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 10.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        backdrop-filter: blur(6px);
    }

    .ag-prop-badge.sale {
        background: rgba(124, 58, 237, 0.9);
        color: #ffffff;
    }

    .ag-prop-badge.rent {
        background: rgba(5, 150, 105, 0.9);
        color: #ffffff;
    }

    .ag-prop-badge.featured {
        background: rgba(245, 158, 11, 0.95);
        color: #ffffff;
    }

    .ag-prop-badge.type {
        background: rgba(15, 23, 42, 0.85);
        color: #ffffff;
    }

    .ag-prop-price-tag {
        position: absolute;
        bottom: 10px;
        right: 10px;
        background: rgba(15, 23, 42, 0.92);
        backdrop-filter: blur(8px);
        color: #ffffff;
        padding: 5px 12px;
        border-radius: 10px;
        font-weight: 900;
        font-size: 15px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        z-index: 2;
    }

    .ag-prop-price-unit {
        font-size: 11px;
        font-weight: 600;
        color: #cbd5e1;
    }

    /* Card Body */
    .ag-prop-body {
        padding: 16px 18px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .ag-prop-title {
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

    .ag-prop-title a {
        color: inherit;
        text-decoration: none;
        transition: color 0.2s;
    }

    .ag-prop-title a:hover {
        color: #059669;
    }

    .ag-prop-loc {
        font-size: 12px;
        color: #64748b;
        display: flex;
        align-items: center;
        gap: 5px;
        margin-bottom: 14px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* 3-Col Spec Grid */
    .ag-prop-specs {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 6px;
        background: #f8fafc;
        border: 1px solid #f1f5f9;
        border-radius: 12px;
        padding: 9px 8px;
        text-align: center;
        margin-bottom: 12px;
    }

    .ag-spec-cell {
        display: flex;
        flex-direction: column;
    }

    .ag-spec-lbl {
        font-size: 10px;
        font-weight: 700;
        color: #94a3b8;
        text-transform: uppercase;
        margin-bottom: 2px;
    }

    .ag-spec-val {
        font-size: 11.5px;
        font-weight: 800;
        color: #1e293b;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .ag-prop-fee-banner {
        background: #fffbeb;
        border: 1px solid #fef3c7;
        border-radius: 8px;
        padding: 5px 10px;
        font-size: 11px;
        color: #92400e;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 14px;
        font-weight: 600;
    }

    /* Action Buttons in Card */
    .ag-prop-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: auto;
    }

    .ag-btn-view-room {
        flex: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 9px 14px;
        border-radius: 10px;
        background: #0f172a;
        color: #ffffff !important;
        font-size: 12.5px;
        font-weight: 800;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .ag-btn-view-room:hover {
        background: #059669;
    }

    .ag-btn-wa-room {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: #ecfdf5;
        color: #047857 !important;
        border: 1.5px solid #a7f3d0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        text-decoration: none;
        flex-shrink: 0;
        transition: all 0.2s ease;
    }

    .ag-btn-wa-room:hover {
        background: #25D366;
        color: #ffffff !important;
        border-color: #25D366;
        transform: scale(1.05);
    }

    /* Reviews Showcase */
    .ag-reviews-container {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 24px;
        padding: 28px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.02);
        margin-bottom: 3rem;
    }

    .ag-reviews-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding-bottom: 1.5rem;
        border-bottom: 1px solid #f1f5f9;
        margin-bottom: 1.75rem;
    }

    .ag-reviews-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 24px;
        margin-bottom: 2rem;
    }

    @media (min-width: 900px) {
        .ag-reviews-grid {
            grid-template-columns: 5fr 7fr;
            gap: 32px;
        }
    }

    .ag-rating-summary-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 22px;
    }

    .ag-rating-breakdown-flex {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 16px;
    }

    .ag-rating-score-col {
        text-align: center;
        flex-shrink: 0;
    }

    .ag-big-score {
        font-size: 46px;
        font-weight: 900;
        color: #0f172a;
        line-height: 1;
        letter-spacing: -0.03em;
    }

    .ag-rating-bars-col {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 6px;
        border-left: 1px solid #e2e8f0;
        padding-left: 16px;
    }

    .ag-bar-row {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 11px;
    }

    .ag-bar-track {
        flex: 1;
        height: 7px;
        border-radius: 9999px;
        background: #e2e8f0;
        overflow: hidden;
    }

    .ag-bar-fill {
        height: 100%;
        background: linear-gradient(90deg, #f59e0b 0%, #fbbf24 100%);
        border-radius: 9999px;
    }

    .ag-review-panel {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 18px;
        padding: 22px;
    }

    .ag-guest-card {
        background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 100%);
        border: 1.5px solid #a7f3d0;
        border-radius: 18px;
        padding: 26px;
        text-align: center;
    }

    /* Single Review Card */
    .ag-single-rev {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 16px 20px;
        margin-bottom: 14px;
        transition: border-color 0.2s ease;
    }

    .ag-single-rev:hover {
        border-color: #cbd5e1;
    }

    .ag-rev-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, #059669 0%, #0f172a 100%);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        font-weight: 800;
        overflow: hidden;
        flex-shrink: 0;
    }

    /* Sticky Bottom Contact Dock */
    .ag-sticky-dock {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(12px);
        border-top: 1px solid #e2e8f0;
        padding: 10px 16px;
        z-index: 998;
        box-shadow: 0 -4px 20px rgba(0,0,0,0.08);
        transform: translateY(100%);
        transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    }

    @media (max-width: 1023px) {
        .ag-sticky-dock {
            bottom: 64px; /* Sits cleanly above the fixed mobile bottom navigation bar */
        }
    }

    .ag-sticky-dock.visible {
        transform: translateY(0);
    }

    .ag-sticky-container {
        width: 100%;
        max-width: 1440px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }
    @media (min-width: 1600px) {
        .ag-sticky-container { max-width: 1600px; }
    }
    @media (max-width: 1366px) {
        .ag-sticky-container { max-width: 1200px; }
    }

    .ag-sticky-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .ag-sticky-avatar {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: #059669;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 16px;
        overflow: hidden;
    }

    .ag-sticky-ctas {
        display: flex;
        align-items: center;
        gap: 8px;
    }
</style>
@endpush

@section('content')
<div class="ag-show-wrapper pb-16">

    <!-- ===== TOP EXECUTIVE COVER BANNER ===== -->
    <header class="ag-cover-banner">
        <div class="ag-cover-pattern"></div>
        <div class="ag-container">
            
            <!-- Breadcrumbs -->
            <nav class="ag-breadcrumb-nav" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span class="ag-breadcrumb-sep"><i class="fas fa-chevron-right"></i></span>
                <a href="{{ route('agencies.index') }}">Agencies</a>
                <span class="ag-breadcrumb-sep"><i class="fas fa-chevron-right"></i></span>
                <span style="color: #ffffff; font-weight: 700;">{{ $agencyName }}</span>
            </nav>

        </div>
    </header>

    <!-- ===== FLOATING EXECUTIVE PROFILE CARD ===== -->
    <div class="ag-container">
        <div class="ag-profile-card">
            <div class="ag-profile-top-row">
                
                {{-- Left: Identity & Badges --}}
                <div class="ag-profile-identity">
                    <div class="ag-profile-avatar-frame">
                        @if($user->avatar)
                            <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $agencyName }}" class="ag-profile-avatar-img">
                        @else
                            {{ strtoupper(substr($agencyName, 0, 1)) }}
                        @endif
                        <span class="ag-profile-verified-badge" title="KYC & Legal Verified">
                            <i class="fas fa-check"></i>
                        </span>
                    </div>

                    <div class="ag-profile-info">
                        <div class="ag-profile-title-row">
                            <h1 class="ag-profile-name">{{ $agencyName }}</h1>
                            <span class="ag-badge-verified">
                                <i class="fas fa-shield-check"></i> Verified Agent
                            </span>
                            @if($user->is_featured_agency)
                                <span class="ag-badge-featured">
                                    <i class="fas fa-crown text-amber-500"></i> Featured
                                </span>
                            @endif
                        </div>

                        <div class="ag-meta-specs-row">
                            <span class="ag-spec-item">
                                <i class="fas fa-user-tie text-emerald-600"></i>
                                <span>{{ $user->name }} (Primary Consultant)</span>
                            </span>
                            @if($user->city)
                                <span class="ag-spec-item">
                                    <i class="fas fa-location-dot text-rose-500"></i>
                                    <span>{{ $user->city }}</span>
                                </span>
                            @endif
                            @if($user->broker_license)
                                <span class="ag-rera-tag">
                                    <i class="fas fa-id-card"></i>
                                    <span>RERA: {{ $user->broker_license }}</span>
                                </span>
                            @endif
                            @if($user->agency_gst)
                                <span class="ag-spec-item">
                                    <i class="fas fa-file-invoice text-slate-400"></i>
                                    <span>GST: {{ $user->agency_gst }}</span>
                                </span>
                            @endif
                        </div>

                        @if($user->agency_address)
                            <div class="ag-profile-address">
                                <i class="fas fa-building text-emerald-600 flex-shrink-0"></i>
                                <span>{{ $user->agency_address }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Right: Direct Contact Actions --}}
                <div class="ag-profile-ctas">
                    @if(!empty($rawPhone))
                        <a href="{{ $waLink }}" target="_blank" rel="noopener" class="ag-btn-main-wa">
                            <i class="fa-brands fa-whatsapp text-lg"></i>
                            <span>Chat on WhatsApp</span>
                        </a>

                        <a href="tel:{{ $rawPhone }}" class="ag-btn-main-call">
                            <i class="fas fa-phone-alt text-emerald-600"></i>
                            <span>Call Agency</span>
                        </a>
                    @endif

                    <button type="button" onclick="shareAgencyProfile()" class="ag-btn-share" title="Share Agency Profile">
                        <i class="fas fa-share-nodes"></i>
                    </button>
                </div>

            </div>

            <!-- 4 Modern Stat Metric Cards -->
            <div class="ag-stats-grid">
                <div class="ag-stat-box">
                    <span class="ag-stat-box-lbl">Active Portfolio</span>
                    <span class="ag-stat-box-val">
                        <i class="fas fa-house-chimney text-emerald-600"></i>
                        <span>{{ $totalListingsCount }} Properties</span>
                    </span>
                </div>

                <div class="ag-stat-box">
                    <span class="ag-stat-box-lbl">Operating Areas</span>
                    <span class="ag-stat-box-val truncate" title="{{ $activeCities->implode(', ') ?: ($user->city ?? 'All Localities') }}">
                        <i class="fas fa-location-dot text-rose-500"></i>
                        <span>{{ $activeCities->implode(', ') ?: ($user->city ?? 'All Localities') }}</span>
                    </span>
                </div>

                <div class="ag-stat-box">
                    <span class="ag-stat-box-lbl">Verification</span>
                    <span class="ag-stat-box-val" style="color: #047857;">
                        <i class="fas fa-shield-halved text-emerald-600"></i>
                        <span>KYC Approved</span>
                    </span>
                </div>

                <a href="#reviews-section" class="ag-stat-box">
                    <span class="ag-stat-box-lbl">Client Trust Rating</span>
                    <span class="ag-stat-box-val" style="color: #b45309;">
                        <i class="fas fa-star text-amber-500"></i>
                        <span>{{ number_format($avgRating, 1) }}</span>
                        <span style="font-size: 11px; color: #64748b; font-weight: 600;">
                            ({{ $totalReviewsCount }} {{ Str::plural('Review', $totalReviewsCount) }})
                        </span>
                    </span>
                </a>
            </div>
        </div>
    </div>

    <!-- ===== PROPERTIES MANAGED SECTION ===== -->
    <main class="ag-container">
        
        <div class="ag-sec-head">
            <div>
                <h2 class="ag-sec-title">Properties Managed by {{ $agencyName }}</h2>
                <p class="ag-sec-subtitle">Connect directly with this agent for photos, walkthroughs, and immediate site visits.</p>
            </div>

            {{-- Filter Tabs --}}
            <div class="ag-filter-tabs">
                <a href="{{ route('agency.show', ['user' => $user->id]) }}"
                   class="ag-tab-pill {{ !request('sort_by') ? 'active' : '' }}">
                    ⚡ Featured
                </a>
                @if(\App\Models\Setting::isRentEnabled())
                <a href="{{ route('agency.show', ['user' => $user->id, 'sort_by' => 'rent_asc']) }}"
                   class="ag-tab-pill {{ request('sort_by') === 'rent_asc' ? 'active' : '' }}">
                    Price: Low to High
                </a>
                <a href="{{ route('agency.show', ['user' => $user->id, 'sort_by' => 'rent_desc']) }}"
                   class="ag-tab-pill {{ request('sort_by') === 'rent_desc' ? 'active' : '' }}">
                    Price: High to Low
                </a>
                @endif
                <a href="{{ route('agency.show', ['user' => $user->id, 'sort_by' => 'newest']) }}"
                   class="ag-tab-pill {{ request('sort_by') === 'newest' ? 'active' : '' }}">
                    ✨ Newest
                </a>
            </div>
        </div>

        @if($properties->count() > 0)
            <div class="ag-property-grid">
                @foreach($properties as $room)
                    <div class="ag-prop-card">
                        
                        {{-- Media Container --}}
                        <div class="ag-prop-media">
                            <img src="{{ $room->photo_url }}"
                                 alt="{{ $room->title }}"
                                 class="ag-prop-img"
                                 loading="lazy"
                                 onerror="this.src='{{ asset('assets/images/default-room.svg') }}'">

                            <div class="ag-prop-badges-strip">
                                @if($room->isForSell())
                                    <span class="ag-prop-badge sale">For Sale</span>
                                @else
                                    <span class="ag-prop-badge rent">For Rent</span>
                                @endif
                                @if($room->is_featured)
                                    <span class="ag-prop-badge featured"><i class="fas fa-crown text-[9px] mr-1"></i>Featured</span>
                                @endif
                                <span class="ag-prop-badge type">{{ $room->roomTypeLabel() }}</span>
                            </div>

                            <div class="ag-prop-price-tag">
                                @if($room->isForSell())
                                    <span style="color: #d8b4fe;">{{ $room->displayPrice() }}</span>
                                @else
                                    <span>₹{{ number_format($room->rent) }}</span>
                                    <span class="ag-prop-price-unit">/mo</span>
                                @endif
                            </div>
                        </div>

                        {{-- Body --}}
                        <div class="ag-prop-body">
                            <h3 class="ag-prop-title">
                                <a href="{{ route('rooms.show', $room) }}">{{ $room->title }}</a>
                            </h3>

                            <div class="ag-prop-loc">
                                <i class="fas fa-location-dot text-rose-500 text-xs"></i>
                                <span>{{ $room->address ? $room->address . ', ' : '' }}{{ $room->city }}</span>
                            </div>

                            {{-- 3-Col Specs --}}
                            <div class="ag-prop-specs">
                                <div class="ag-spec-cell">
                                    <span class="ag-spec-lbl">Furnishing</span>
                                    <span class="ag-spec-val capitalize">{{ $room->furnishingTypeLabel() }}</span>
                                </div>
                                <div class="ag-spec-cell">
                                    <span class="ag-spec-lbl">For</span>
                                    <span class="ag-spec-val capitalize">{{ $room->tenantTypeLabel() }}</span>
                                </div>
                                <div class="ag-spec-cell">
                                    <span class="ag-spec-lbl">Area</span>
                                    <span class="ag-spec-val">{{ $room->area_sqft ? number_format((float)$room->area_sqft) . ' sqft' : 'Std' }}</span>
                                </div>
                            </div>

                            @if($room->broker_fee)
                                <div class="ag-prop-fee-banner">
                                    <span>Brokerage Fee:</span>
                                    <span style="font-weight: 800; color: #78350f;">₹{{ number_format($room->broker_fee) }}</span>
                                </div>
                            @endif

                            {{-- Action Buttons --}}
                            <div class="ag-prop-actions">
                                <a href="{{ route('rooms.show', $room) }}" class="ag-btn-view-room">
                                    <span>View Room</span>
                                    <i class="fas fa-arrow-right text-[10px]"></i>
                                </a>

                                @if(!empty($rawPhone))
                                    @php
                                        $roomDigits = $digits ?? preg_replace('/\D+/', '', $rawPhone);
                                        $roomWaMsg = "Hello {$agencyName}! Maine aapka listing '{$room->title}' {$siteName} par dekha. Kya ye available hai? " . route('rooms.show', $room);
                                        $roomWaLink = "https://wa.me/{$roomDigits}?text=" . rawurlencode($roomWaMsg);
                                    @endphp
                                    <a href="{{ $roomWaLink }}" target="_blank" rel="noopener" class="ag-btn-wa-room" title="Chat on WhatsApp about this property">
                                        <i class="fa-brands fa-whatsapp"></i>
                                    </a>
                                @endif
                            </div>
                        </div>

                    </div>
                @endforeach
            </div>

            @if($properties->hasPages())
                <div style="margin-top: 2rem; display: flex; justify-content: center;">
                    {{ $properties->links() }}
                </div>
            @endif
        @else
            <!-- Empty Properties State -->
            <div style="background: #ffffff; border: 1.5px dashed #cbd5e1; border-radius: 20px; padding: 48px 24px; text-align: center; max-width: 480px; margin: 2rem auto;">
                <div style="width: 60px; height: 60px; border-radius: 50%; background: #f1f5f9; color: #94a3b8; display: flex; align-items: center; justify-content: center; font-size: 24px; margin: 0 auto 16px;">
                    <i class="fas fa-building-circle-xmark"></i>
                </div>
                <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">No Active Properties Available</h3>
                <p style="font-size: 13px; color: #64748b; margin: 0 0 18px;">All properties managed by this agency are currently leased or under agreement.</p>
                <a href="{{ route('rooms.index') }}" style="display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px; border-radius: 12px; background: #0f172a; color: #ffffff; font-size: 12.5px; font-weight: 700; text-decoration: none;">
                    Browse All Properties
                </a>
            </div>
        @endif

        <!-- ===== RATINGS & CLIENT REVIEWS SECTION ===== -->
        <section id="reviews-section" class="ag-reviews-container">
            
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

            <div class="ag-reviews-head">
                <div>
                    <h2 style="font-size: 21px; font-weight: 900; color: #0f172a; margin: 0; display: flex; align-items: center; gap: 10px;">
                        <span>Ratings &amp; Client Reviews</span>
                        <span style="font-size: 13px; font-weight: 800; padding: 3px 10px; border-radius: 9999px; background: #fef3c7; color: #92400e; border: 1px solid #fde68a;">
                            ★ {{ number_format($avgRating, 1) }}
                        </span>
                    </h2>
                    <p style="font-size: 13px; color: #64748b; margin: 4px 0 0;">Verified feedback from genuine tenants and property buyers.</p>
                </div>

                <div style="font-size: 12px; font-weight: 700; color: #059669; display: flex; align-items: center; gap: 6px;">
                    <i class="fas fa-shield-check"></i>
                    <span>Verified Reviews System</span>
                </div>
            </div>

            <!-- Breakdown & Review Form Grid -->
            <div class="ag-reviews-grid">
                
                {{-- Left: Rating Breakdown --}}
                <div class="ag-rating-summary-box">
                    <div class="ag-rating-breakdown-flex">
                        <div class="ag-rating-score-col">
                            <span class="ag-big-score">{{ number_format($avgRating, 1) }}</span>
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

                        <div class="ag-rating-bars-col">
                            @foreach([5, 4, 3, 2, 1] as $star)
                                @php
                                    $count = $ratingCounts[$star] ?? 0;
                                    $pct = $totalReviewsCount > 0 ? round(($count / $totalReviewsCount) * 100) : 0;
                                @endphp
                                <div class="ag-bar-row">
                                    <span style="width: 26px; font-weight: 700; color: #475569;">{{ $star }} ★</span>
                                    <div class="ag-bar-track">
                                        <div class="ag-bar-fill" style="width: {{ $pct }}%;"></div>
                                    </div>
                                    <span style="width: 20px; font-weight: 700; color: #94a3b8; text-align: right;">{{ $count }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div style="padding-top: 14px; border-top: 1px solid #e2e8f0; font-size: 11.5px; color: #64748b; display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-circle-info text-emerald-600"></i>
                        <span>Client reviews are authenticated to guarantee 100% genuine ratings.</span>
                    </div>
                </div>

                {{-- Right: Submit Review Form / Login CTA --}}
                <div>
                    @auth
                        @if(auth()->id() === $user->id)
                            <div style="padding: 24px; border-radius: 18px; background: #f8fafc; border: 1px solid #e2e8f0; text-align: center;">
                                <i class="fas fa-user-shield" style="font-size: 28px; color: #94a3b8; margin-bottom: 8px;"></i>
                                <h4 style="font-size: 14px; font-weight: 800; color: #0f172a; margin: 0 0 4px;">Agency Owner Notice</h4>
                                <p style="font-size: 12px; color: #64748b; margin: 0;">You are viewing your own agency profile. You cannot post reviews on your own business.</p>
                            </div>
                        @else
                            <div class="ag-review-panel">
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
                                                    <button type="button" class="star-btn {{ $i <= $currentRating ? 'text-amber-400' : 'text-slate-300' }}" data-value="{{ $i }}" title="{{ $i }} Star{{ $i > 1 ? 's' : '' }}" style="background: none; border: none; font-size: 26px; cursor: pointer; color: {{ $i <= $currentRating ? '#f59e0b' : '#cbd5e1' }};">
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
                        <div class="ag-guest-card">
                            <div style="width: 48px; height: 48px; border-radius: 14px; background: #059669; color: #ffffff; display: flex; align-items: center; justify-content: center; font-size: 20px; margin: 0 auto 12px; box-shadow: 0 4px 10px rgba(5, 150, 105, 0.3);">
                                <i class="fas fa-star"></i>
                            </div>
                            <h4 style="font-size: 16px; font-weight: 900; color: #0f172a; margin: 0 0 6px;">Rented or Visited with {{ $agencyName }}?</h4>
                            <p style="font-size: 12.5px; color: #475569; max-width: 420px; margin: 0 auto 18px; line-height: 1.5;">
                                Log in to share your genuine feedback, site visit experience, and rate this agency to help other tenants.
                            </p>
                            <a href="{{ route('login') }}" style="display: inline-flex; align-items: center; gap: 8px; padding: 10px 22px; border-radius: 12px; background: #0f172a; color: #ffffff !important; font-size: 13px; font-weight: 800; text-decoration: none; box-shadow: 0 4px 12px rgba(15, 23, 42, 0.2);">
                                <i class="fas fa-right-to-bracket text-xs"></i>
                                <span>Log In to Leave a Review</span>
                            </a>
                        </div>
                    @endauth
                </div>

            </div>

            {{-- Recent Reviews List --}}
            <div style="padding-top: 1.5rem; border-top: 1px solid #f1f5f9;">
                <h3 style="font-size: 16px; font-weight: 900; color: #0f172a; margin: 0 0 16px;">
                    Recent Client Reviews ({{ $totalReviewsCount }})
                </h3>

                @if($recentReviews->count() > 0)
                    <div>
                        @foreach($recentReviews as $rev)
                            <div class="ag-single-rev">
                                <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 8px;">
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <div class="ag-rev-avatar">
                                            @if($rev->user && $rev->user->avatar)
                                                <img src="{{ asset('storage/' . $rev->user->avatar) }}" alt="{{ $rev->user->name }}" style="width: 100%; height: 100%; object-fit: cover;">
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
                                    <p style="font-size: 13px; color: #334155; line-height: 1.55; margin: 10px 0 0; padding-left: 52px;">
                                        "{{ $rev->comment }}"
                                    </p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div style="text-align: center; padding: 32px 16px; background: #f8fafc; border: 1px dashed #e2e8f0; border-radius: 16px;">
                        <i class="fas fa-comment-dots" style="font-size: 28px; color: #cbd5e1; margin-bottom: 8px;"></i>
                        <h4 style="font-size: 14px; font-weight: 800; color: #475569; margin: 0 0 4px;">No client reviews yet</h4>
                        <p style="font-size: 12px; color: #94a3b8; margin: 0 auto; max-width: 360px;">Be the first client or tenant to rate {{ $agencyName }} and share your feedback!</p>
                    </div>
                @endif
            </div>

        </section>

    </main>

    <!-- ===== STICKY BOTTOM QUICK CONNECT DOCK ===== -->
    <div id="ag-sticky-dock" class="ag-sticky-dock">
        <div class="ag-sticky-container">
            <div class="ag-sticky-info">
                <div class="ag-sticky-avatar">
                    @if($user->avatar)
                        <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $agencyName }}" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        {{ strtoupper(substr($agencyName, 0, 1)) }}
                    @endif
                </div>
                <div>
                    <h4 style="font-size: 13.5px; font-weight: 800; color: #0f172a; margin: 0; line-height: 1.2;">{{ $agencyName }}</h4>
                    <span style="font-size: 11px; color: #059669; font-weight: 700;">★ {{ number_format($avgRating, 1) }} Verified Consultant</span>
                </div>
            </div>

            <div class="ag-sticky-ctas">
                @if(!empty($rawPhone))
                    <a href="{{ $waLink }}" target="_blank" rel="noopener" class="ag-btn-main-wa" style="padding: 9px 16px; font-size: 12.5px;">
                        <i class="fa-brands fa-whatsapp"></i>
                        <span>WhatsApp</span>
                    </a>

                    <a href="tel:{{ $rawPhone }}" class="ag-btn-main-call" style="padding: 9px 14px; font-size: 12.5px;">
                        <i class="fas fa-phone-alt"></i>
                        <span>Call</span>
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- ===== FLOATING TOAST NOTIFICATION ===== -->
    <div id="agency-toast" style="position: fixed; bottom: 24px; left: 50%; transform: translate(-50%, 16px); z-index: 9999; transition: all 0.3s ease; opacity: 0; pointer-events: none;">
        <div style="display: flex; align-items: center; gap: 10px; padding: 12px 20px; border-radius: 14px; background: #0f172a; color: #ffffff; box-shadow: 0 10px 25px rgba(0,0,0,0.25); font-size: 12.5px; font-weight: 700;">
            <span style="width: 20px; height: 20px; border-radius: 50%; background: #10b981; color: #ffffff; display: flex; align-items: center; justify-content: center; font-size: 10px;">
                <i class="fas fa-check"></i>
            </span>
            <span id="agency-toast-msg">Link copied to clipboard!</span>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Star Rating Interactivity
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

    // Sticky Bottom Quick Connect Dock on Scroll
    var stickyDock = document.getElementById('ag-sticky-dock');
    if (stickyDock) {
        var profileCard = document.querySelector('.ag-profile-card');
        window.addEventListener('scroll', function() {
            var scrollPos = window.scrollY || window.pageYOffset;
            var triggerPoint = profileCard ? (profileCard.offsetTop + profileCard.offsetHeight - 50) : 350;
            if (scrollPos > triggerPoint) {
                stickyDock.classList.add('visible');
            } else {
                stickyDock.classList.remove('visible');
            }
        });
    }
});

function shareAgencyProfile() {
    var shareUrl = window.location.href;
    var shareTitle = @json($agencyName . ' - Verified Real Estate Agency');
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

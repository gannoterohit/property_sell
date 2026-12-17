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
       AGENCY DIRECTORY - ULTRA-MODERN PREMIUM DESIGN SYSTEM
       ======================================================== */
    :root {
        --ag-primary: var(--primary, var(--primary, #059669));
        --ag-primary-dark: var(--primary-dark, var(--primary-dark, #047857));
        --ag-primary-light: rgba(var(--primary-rgb, 16, 185, 129), 0.1);
        --ag-dark: #0f172a;
        --ag-slate: #1e293b;
        --ag-muted: #64748b;
        --ag-border: #e2e8f0;
        --ag-card-bg: #ffffff;
        --ag-wa: #25D366;
    }

    .ag-directory-wrapper {
        background-color: #f8fafc;
        min-height: 100vh;
        color: var(--ag-dark);
        font-family: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif;
    }

    /* Executive Hero Header with Architectural Backdrop */
    .ag-hero {
        position: relative;
        background: linear-gradient(135deg, #0b1329 0%, #0f172a 50%, color-mix(in srgb, var(--primary, #064e3b) 25%, #0f172a) 100%);
        color: #ffffff;
        padding: 3.25rem 0 4.5rem;
        overflow: hidden;
    }

    .ag-hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background-image: 
            radial-gradient(circle at 15% 20%, rgba(var(--primary-rgb, 16, 185, 129), 0.18) 0%, transparent 40%),
            radial-gradient(circle at 85% 80%, rgba(56, 189, 248, 0.12) 0%, transparent 45%);
        pointer-events: none;
    }

    .ag-hero-pattern {
        position: absolute;
        inset: 0;
        opacity: 0.04;
        background-image: radial-gradient(#ffffff 1px, transparent 1px);
        background-size: 24px 24px;
        pointer-events: none;
    }

    .ag-hero-container,
    .ag-content-container,
    .ag-trust-container {
        width: 100%;
        max-width: 1600px !important;
        margin-left: auto;
        margin-right: auto;
        padding-left: 24px;
        padding-right: 24px;
        box-sizing: border-box;
    }
    @media (min-width: 1600px) {
        .ag-hero-container,
        .ag-content-container,
        .ag-trust-container {
            max-width: 1600px !important;
            padding-left: 32px !important;
            padding-right: 32px !important;
        }
    }
    @media (min-width: 1241px) and (max-width: 1599px) {
        .ag-hero-container,
        .ag-content-container,
        .ag-trust-container {
            max-width: 1600px !important;
            padding-left: 48px !important;
            padding-right: 48px !important;
        }
    }
    @media (min-width: 1024px) and (max-width: 1240px) {
        .ag-hero-container,
        .ag-content-container,
        .ag-trust-container {
            max-width: 100% !important;
            padding-left: 14px !important;
            padding-right: 14px !important;
        }
    }
    @media (max-width: 1023px) {
        .ag-hero-container,
        .ag-content-container,
        .ag-trust-container {
            max-width: 100% !important;
            padding-left: 16px !important;
            padding-right: 16px !important;
        }
    }
    @media (max-width: 767px) {
        .ag-hero-container,
        .ag-content-container,
        .ag-trust-container {
            max-width: 100% !important;
            padding-left: 14px !important;
            padding-right: 14px !important;
        }
    }
    .ag-hero-container {
        position: relative;
        z-index: 2;
    }

    /* Breadcrumbs */
    .ag-breadcrumbs {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12.5px;
        font-weight: 600;
        color: #94a3b8;
        margin-bottom: 1.25rem;
    }

    .ag-breadcrumbs a {
        color: #cbd5e1;
        text-decoration: none;
        transition: color 0.2s;
    }

    .ag-breadcrumbs a:hover {
        color: var(--primary, #34d399);
    }

    .ag-breadcrumbs-sep {
        color: #64748b;
        font-size: 10px;
    }

    /* Pill Badges */
    .ag-pill-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 14px;
        border-radius: 9999px;
        background: rgba(16, 185, 129, 0.15);
        border: 1px solid rgba(52, 211, 153, 0.35);
        color: var(--primary, #34d399);
        font-size: 11.5px;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        margin-bottom: 1rem;
        backdrop-filter: blur(8px);
    }

    .ag-pulse-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background-color: var(--primary, #10b981);
        box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
        animation: ag-pulse 2s infinite;
    }

    @keyframes ag-pulse {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
        70% { transform: scale(1); box-shadow: 0 0 0 8px rgba(16, 185, 129, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
    }

    .ag-hero-title {
        font-size: clamp(26px, 3.8vw, 42px);
        font-weight: 900;
        color: #ffffff;
        line-height: 1.18;
        letter-spacing: -0.025em;
        margin: 0 0 0.85rem;
    }

    .ag-title-gradient {
        background: linear-gradient(135deg, var(--primary, #e9781c) 0%, var(--primary, #e9781c) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .ag-hero-subtext {
        font-size: clamp(14px, 1.4vw, 16px);
        color: #cbd5e1;
        line-height: 1.6;
        max-width: 720px;
        margin: 0 0 1.75rem;
        font-weight: 400;
    }

    /* Trust Counter Badges */
    .ag-stats-strip {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 2rem;
    }

    .ag-stat-chip {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.12);
        padding: 7px 16px;
        border-radius: 9999px;
        font-size: 12.5px;
        backdrop-filter: blur(10px);
    }

    .ag-stat-chip strong {
        color: #ffffff;
        font-weight: 800;
    }

    .ag-stat-chip span {
        color: #94a3b8;
    }

    /* Floating Elevated Search Box */
    .ag-search-card {
        background: #ffffff;
        border: 1px solid rgba(226, 232, 240, 0.9);
        border-radius: 20px;
        padding: 12px;
        box-shadow: 0 20px 40px -15px rgba(15, 23, 42, 0.15), 0 0 0 1px rgba(15, 23, 42, 0.04);
        position: relative;
    }

    .ag-search-form {
        display: grid;
        grid-template-columns: 1fr;
        gap: 10px;
    }

    @media (min-width: 768px) {
        .ag-search-form {
            grid-template-columns: 2.2fr 1.2fr 1.2fr auto;
            align-items: center;
        }
    }

    .ag-input-wrap {
        position: relative;
    }

    .ag-input-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 14px;
        pointer-events: none;
    }

    .ag-input {
        width: 100%;
        padding: 12px 14px 12px 42px;
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 14px;
        font-size: 13.5px;
        font-weight: 600;
        color: #0f172a;
        outline: none;
        transition: all 0.2s ease;
        box-sizing: border-box;
    }

    .ag-input:focus {
        background: #ffffff;
        border-color: var(--primary, #059669);
        box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.15);
    }

    .ag-select {
        width: 100%;
        padding: 12px 14px 12px 38px;
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 14px;
        font-size: 13.5px;
        font-weight: 600;
        color: #0f172a;
        outline: none;
        transition: all 0.2s ease;
        box-sizing: border-box;
        cursor: pointer;
    }

    .ag-select:focus {
        background: #ffffff;
        border-color: var(--primary, #059669);
        box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.15);
    }

    .ag-btn-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: linear-gradient(135deg, var(--primary, var(--primary, #059669)) 0%, var(--primary-dark, var(--primary-dark, #047857)) 100%);
        color: #ffffff;
        border: none;
        padding: 12px 24px;
        border-radius: 14px;
        font-size: 14px;
        font-weight: 800;
        cursor: pointer;
        transition: all 0.25s ease;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.3);
        white-space: nowrap;
    }

    .ag-btn-submit:hover {
        background: linear-gradient(135deg, var(--primary-dark, var(--primary-dark, #047857)) 0%, var(--primary, var(--primary, #059669)) 100%);
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(5, 150, 105, 0.4);
    }

    .ag-btn-reset {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        background: #f1f5f9;
        color: #64748b;
        border-radius: 14px;
        text-decoration: none;
        transition: all 0.2s;
        border: 1px solid #e2e8f0;
    }

    .ag-btn-reset:hover {
        background: #fee2e2;
        color: #ef4444;
        border-color: #fca5a5;
    }

    /* Quick City Filters */
    .ag-quick-cities {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        margin-top: 14px;
        padding-top: 12px;
        border-top: 1px solid #f1f5f9;
    }

    .ag-quick-city-label {
        font-size: 11.5px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .ag-city-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 12px;
        border-radius: 9999px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        color: #475569;
    }

    .ag-city-pill:hover {
        background: rgba(var(--primary-rgb, 16, 185, 129), 0.1);
        border-color: #a7f3d0;
        color: var(--primary-dark, #047857);
    }

    .ag-city-pill.active {
        background: var(--primary, #059669);
        border-color: var(--primary, #059669);
        color: #ffffff;
        box-shadow: 0 2px 6px rgba(5, 150, 105, 0.3);
    }

    /* Main Directory Content */
    .ag-content-container {
        margin: -1.5rem auto 3rem;
        position: relative;
        z-index: 5;
    }

    /* Directory Header Row */
    .ag-dir-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 18px 24px;
        margin-bottom: 24px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.02);
    }

    .ag-dir-title {
        font-size: 19px;
        font-weight: 900;
        color: #0f172a;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .ag-count-badge {
        font-size: 11.5px;
        font-weight: 800;
        padding: 3px 10px;
        border-radius: 9999px;
        background: rgba(var(--primary-rgb, 16, 185, 129), 0.1);
        color: var(--primary-dark, #047857);
        border: 1px solid #a7f3d0;
    }

    .ag-dir-subtitle {
        font-size: 13px;
        color: #64748b;
        margin: 3px 0 0;
    }

    /* Grid of Agency Cards */
    .ag-cards-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 24px;
    }

    @media (min-width: 900px) {
        .ag-cards-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    /* Modern Agency Card */
    .ag-card {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 22px;
        padding: 24px;
        box-shadow: 0 4px 15px -3px rgba(15, 23, 42, 0.04), 0 2px 6px -2px rgba(15, 23, 42, 0.02);
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
    }

    .ag-card:hover {
        transform: translateY(-4px);
        border-color: #cbd5e1;
        box-shadow: 0 16px 30px -8px rgba(15, 23, 42, 0.09), 0 0 0 1px rgba(5, 150, 105, 0.1);
    }

    .ag-card-featured-bar {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #f59e0b 0%, #fbbf24 100%);
    }

    /* Top Identity Section */
    .ag-card-identity {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        margin-bottom: 16px;
    }

    .ag-avatar-wrap {
        position: relative;
        width: 68px;
        height: 68px;
        border-radius: 18px;
        background: linear-gradient(135deg, var(--primary, var(--primary, #059669)) 0%, #0f172a 100%);
        color: #ffffff;
        font-size: 26px;
        font-weight: 900;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 8px 18px -4px rgba(5, 150, 105, 0.3);
        flex-shrink: 0;
    }

    .ag-avatar-img {
        width: 100%;
        height: 100%;
        border-radius: 18px;
        object-fit: cover;
    }

    .ag-verified-badge-pill {
        position: absolute;
        bottom: -4px;
        right: -4px;
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background-color: var(--primary, #10b981);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        border: 2px solid #ffffff;
        box-shadow: 0 2px 4px rgba(0,0,0,0.15);
    }

    .ag-info-body {
        flex: 1;
        min-width: 0;
    }

    .ag-meta-tags {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
        margin-bottom: 6px;
    }

    .ag-tag-featured {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
        padding: 2px 8px;
        border-radius: 6px;
        font-size: 10.5px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .ag-tag-kyc {
        background: rgba(var(--primary-rgb, 16, 185, 129), 0.1);
        color: var(--primary-dark, #047857);
        border: 1px solid #a7f3d0;
        padding: 2px 8px;
        border-radius: 6px;
        font-size: 10.5px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .ag-tag-city {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #e2e8f0;
        padding: 2px 8px;
        border-radius: 6px;
        font-size: 10.5px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .ag-title {
        font-size: 17.5px;
        font-weight: 900;
        color: #0f172a;
        margin: 0 0 4px;
        line-height: 1.3;
    }

    .ag-title a {
        color: inherit;
        text-decoration: none;
        transition: color 0.2s;
    }

    .ag-title a:hover {
        color: var(--primary, #059669);
    }

    .ag-agent-line {
        font-size: 12.5px;
        color: #64748b;
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 2px;
    }

    .ag-agent-name {
        font-weight: 700;
        color: #334155;
    }

    .ag-rera-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 11px;
        font-weight: 700;
        color: #b45309;
        background: #fffbeb;
        border: 1px solid #fef3c7;
        padding: 2px 7px;
        border-radius: 6px;
        margin-top: 4px;
    }

    .ag-address-line {
        font-size: 12px;
        color: #64748b;
        display: flex;
        align-items: center;
        gap: 6px;
        margin-top: 6px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* Key Metrics 2-Col Box */
    .ag-metrics-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin: 16px 0;
    }

    .ag-metric-box {
        background: #f8fafc;
        border: 1px solid #f1f5f9;
        border-radius: 14px;
        padding: 10px 14px;
        display: flex;
        flex-direction: column;
    }

    .ag-metric-lbl {
        font-size: 10.5px;
        font-weight: 700;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 2px;
    }

    .ag-metric-val {
        font-size: 14px;
        font-weight: 900;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    /* Mini Property Preview Strip */
    .ag-preview-section {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 12px;
        margin-bottom: 18px;
    }

    .ag-preview-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 10px;
        font-size: 11.5px;
        font-weight: 800;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .ag-preview-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 8px;
    }

    .ag-preview-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
        text-decoration: none;
        display: flex;
        flex-direction: column;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .ag-preview-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0,0,0,0.06);
    }

    .ag-preview-img-wrap {
        position: relative;
        width: 100%;
        height: 64px;
        background: #e2e8f0;
        overflow: hidden;
    }

    .ag-preview-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .ag-preview-price {
        position: absolute;
        bottom: 4px;
        left: 4px;
        background: rgba(15, 23, 42, 0.88);
        color: #ffffff;
        font-size: 9.5px;
        font-weight: 800;
        padding: 1px 5px;
        border-radius: 4px;
        backdrop-filter: blur(2px);
    }

    .ag-preview-title {
        padding: 5px 6px;
        font-size: 10.5px;
        font-weight: 700;
        color: #334155;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        line-height: 1.2;
    }

    .ag-preview-empty {
        padding: 10px;
        text-align: center;
        font-size: 12px;
        color: #64748b;
        font-weight: 600;
    }

    /* Actions Footer */
    .ag-card-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        padding-top: 14px;
        border-top: 1px solid #f1f5f9;
    }

    .ag-btn-portfolio {
        flex: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 16px;
        border-radius: 12px;
        background: #0f172a;
        color: #ffffff !important;
        font-size: 13px;
        font-weight: 800;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .ag-btn-portfolio:hover {
        background: var(--primary, #059669);
        transform: translateY(-1px);
    }

    .ag-btn-wa {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 10px 14px;
        border-radius: 12px;
        background: rgba(var(--primary-rgb, 16, 185, 129), 0.1);
        color: var(--primary-dark, #047857) !important;
        border: 1.5px solid #a7f3d0;
        font-size: 13px;
        font-weight: 800;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .ag-btn-wa:hover {
        background: #25D366;
        color: #ffffff !important;
        border-color: #25D366;
        transform: translateY(-1px);
    }

    .ag-btn-call {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: #f1f5f9;
        color: #334155 !important;
        border: 1px solid #e2e8f0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        text-decoration: none;
        transition: all 0.2s ease;
        flex-shrink: 0;
    }

    .ag-btn-call:hover {
        background: #0f172a;
        color: #ffffff !important;
        border-color: #0f172a;
    }

    /* Trust Feature Strip */
    .ag-trust-strip {
        max-width: 1440px;
        margin: 3.5rem auto 2rem;
        padding: 0 1rem;
    }

    .ag-trust-box {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 24px;
        padding: 32px 24px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.03);
    }

    .ag-trust-heading {
        text-align: center;
        max-width: 540px;
        margin: 0 auto 28px;
    }

    .ag-trust-heading h3 {
        font-size: 22px;
        font-weight: 900;
        color: #0f172a;
        margin: 8px 0 6px;
    }

    .ag-trust-heading p {
        font-size: 13.5px;
        color: #64748b;
        margin: 0;
    }

    .ag-trust-features-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 20px;
    }

    @media (min-width: 768px) {
        .ag-trust-features-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    .ag-trust-feature-col {
        padding: 16px;
        border-radius: 16px;
        background: #f8fafc;
        border: 1px solid #f1f5f9;
        transition: transform 0.2s;
    }

    .ag-trust-feature-col:hover {
        transform: translateY(-2px);
    }

    .ag-trust-icon-box {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        margin-bottom: 12px;
    }

    .ag-trust-feature-col h4 {
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 6px;
    }

    .ag-trust-feature-col p {
        font-size: 12.5px;
        color: #64748b;
        margin: 0;
        line-height: 1.5;
    }
</style>
@endpush

@section('content')
<div class="ag-directory-wrapper pb-16">

    <!-- ===== MODERN ARCHITECTURAL HERO SECTION ===== -->
    <header class="ag-hero">
        <div class="ag-hero-pattern"></div>
        <div class="ag-hero-container">
            
            <!-- Breadcrumbs -->
            <nav class="ag-breadcrumbs" aria-label="Breadcrumbs">
                <a href="{{ route('home') }}">Home</a>
                <span class="ag-breadcrumbs-sep"><i class="fas fa-chevron-right"></i></span>
                <span style="color: #ffffff; font-weight: 700;">Verified Agencies Directory</span>
                @if($activeCity)
                    <span class="ag-breadcrumbs-sep"><i class="fas fa-chevron-right"></i></span>
                    <span style="color: var(--primary, #34d399); font-weight: 800;">{{ $activeCity }}</span>
                @endif
            </nav>

            <!-- Pill Badge -->
            <div class="ag-pill-badge">
                <span class="ag-pulse-dot"></span>
                <span>100% KYC &amp; RERA Verified Network</span>
            </div>

            <!-- Title & Subtitle -->
            <h1 class="ag-hero-title">
                Verified Real Estate Agencies <span class="ag-title-gradient">&amp; Consultants</span>
            </h1>

            <p class="ag-hero-subtext">
                Connect directly with certified property consultants and authorized real estate agencies in {{ $activeCity ?: 'Indore & MP' }}. Zero contact unlock charges, transparent portfolios, and instant WhatsApp support.
            </p>

            <!-- Live Stats Strip -->
            <div class="ag-stats-strip">
                <div class="ag-stat-chip">
                    <i class="fas fa-shield-halved text-emerald-400"></i>
                    <span><strong>{{ $totalAgenciesCount }}</strong> Verified Agencies</span>
                </div>
                <div class="ag-stat-chip">
                    <i class="fas fa-building-circle-check text-sky-400"></i>
                    <span><strong>{{ $totalBrokerProperties }}</strong> Active Properties</span>
                </div>
                <div class="ag-stat-chip">
                    <i class="fa-brands fa-whatsapp text-emerald-400"></i>
                    <span><strong>Zero Paywall</strong> Direct WhatsApp Connect</span>
                </div>
            </div>

            <!-- Integrated Floating Search Box -->
            <div class="ag-search-card">
                <form method="GET" action="{{ route('agencies.index') }}" class="ag-search-form">
                    {{-- Keyword Input --}}
                    <div class="ag-input-wrap">
                        <span class="ag-input-icon">
                            <i class="fas fa-magnifying-glass"></i>
                        </span>
                        <input type="text" name="q" value="{{ request('q') }}"
                               placeholder="Search agency, agent name, locality, or RERA..."
                               class="ag-input">
                    </div>

                    {{-- City Selector --}}
                    <div class="ag-input-wrap">
                        <span class="ag-input-icon">
                            <i class="fas fa-location-dot text-rose-500"></i>
                        </span>
                        <select name="city" class="ag-select">
                            <option value="">All Operating Cities</option>
                            @foreach($availableCities as $c)
                                <option value="{{ $c }}" {{ request('city') === $c ? 'selected' : '' }}>
                                    {{ $c }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Sort Selector --}}
                    <div class="ag-input-wrap">
                        <span class="ag-input-icon">
                            <i class="fas fa-arrow-down-wide-short text-amber-500"></i>
                        </span>
                        <select name="sort_by" class="ag-select">
                            <option value="popular" {{ request('sort_by') === 'popular' ? 'selected' : '' }}>⚡ Most Active</option>
                            <option value="rating" {{ request('sort_by') === 'rating' ? 'selected' : '' }}>⭐ Top Rated</option>
                            <option value="properties" {{ request('sort_by') === 'properties' ? 'selected' : '' }}>🏢 Most Listings</option>
                            <option value="name" {{ request('sort_by') === 'name' ? 'selected' : '' }}>🔤 Name (A-Z)</option>
                        </select>
                    </div>

                    {{-- Action Buttons --}}
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <button type="submit" class="ag-btn-submit">
                            <i class="fas fa-search"></i>
                            <span>Search</span>
                        </button>

                        @if(request()->filled('q') || request()->filled('city') || request()->filled('sort_by'))
                            <a href="{{ route('agencies.index') }}" class="ag-btn-reset" title="Reset All Filters">
                                <i class="fas fa-rotate-left"></i>
                            </a>
                        @endif
                    </div>
                </form>

                {{-- Quick City Chips --}}
                @if($availableCities->count() > 0)
                    <div class="ag-quick-cities">
                        <span class="ag-quick-city-label"><i class="fas fa-map-pin mr-1"></i> Quick Cities:</span>
                        <a href="{{ route('agencies.index', request()->except('city')) }}"
                           class="ag-city-pill {{ !request('city') ? 'active' : '' }}">
                            All
                        </a>
                        @foreach($availableCities->take(6) as $qCity)
                            <a href="{{ route('agencies.index', array_merge(request()->all(), ['city' => $qCity])) }}"
                               class="ag-city-pill {{ request('city') === $qCity ? 'active' : '' }}">
                                {{ $qCity }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    </header>

    <!-- ===== MAIN CONTENT DIRECTORY ===== -->
    <main class="ag-content-container">
        
        <!-- Header Bar -->
        <div class="ag-dir-header">
            <div>
                <h2 class="ag-dir-title">
                    <span>Verified Real Estate Partners</span>
                    <span class="ag-count-badge">
                        {{ $agencies->total() }} {{ Str::plural('Agency', $agencies->total()) }}
                    </span>
                </h2>
                <p class="ag-dir-subtitle">
                    Hand-picked licensed consultants with verified identities and active rental/sale portfolios.
                </p>
            </div>

            @if(request()->filled('city'))
                <div style="display: inline-flex; align-items: center; gap: 8px; padding: 6px 12px; background: #f1f5f9; border-radius: 10px; font-size: 12.5px; font-weight: 700; color: #1e293b; border: 1px solid #e2e8f0;">
                    <i class="fas fa-location-dot text-rose-500"></i>
                    <span>Filtering: {{ request('city') }}</span>
                    <a href="{{ route('agencies.index', request()->except('city')) }}" style="color: #94a3b8; text-decoration: none; margin-left: 4px;" title="Clear city filter">
                        <i class="fas fa-times-circle hover:text-rose-500"></i>
                    </a>
                </div>
            @endif
        </div>

        @if($agencies->count() > 0)
            <div class="ag-cards-grid">
                @foreach($agencies as $agency)
                    @php
                        $agencyDisplayName = $agency->agency_name ?: ($agency->name . ' Real Estate');
                        
                        // Merge listings from both relations safely
                        $userRooms = $agency->rooms ?? collect();
                        $brokerRooms = $agency->brokerProperties ?? collect();
                        $mergedListings = $userRooms->merge($brokerRooms)->unique('id')->values();

                        $operatingCities = $mergedListings->pluck('city')->filter()->unique()->values();
                        $primaryCity = $operatingCities->first() ?: ($agency->city ?: 'Indore');
                        $activeCount = (int) ($agency->active_rooms_count ?? $mergedListings->count());
                        
                        // Clean phone digits for WhatsApp
                        $rawPhone = trim((string) ($agency->phone ?? ''));
                        $digits = preg_replace('/\D+/', '', $rawPhone);
                        if (strlen($digits) === 10) $digits = '91' . $digits;
                        elseif (strlen($digits) === 11 && str_starts_with($digits, '0')) $digits = '91' . substr($digits, 1);
                        
                        $waMsg = "Hello {$agencyDisplayName}! Maine aapki agency profile {$siteName} par dekhi hai. Mujhe rental/sale properties ke baare mein jaankari chahiye.";
                        $waLink = !empty($digits) ? "https://wa.me/{$digits}?text=" . rawurlencode($waMsg) : null;

                        // Preview properties (up to 3)
                        $previewListings = $mergedListings->take(3);
                    @endphp

                    <!-- Modern Premium Agency Card -->
                    <div class="ag-card">
                        @if($agency->is_featured_agency)
                            <div class="ag-card-featured-bar"></div>
                        @endif

                        <div>
                            <!-- Identity Row -->
                            <div class="ag-card-identity">
                                <div class="ag-avatar-wrap">
                                    @if($agency->avatar)
                                        <img src="{{ asset('storage/' . $agency->avatar) }}" alt="{{ $agencyDisplayName }}" class="ag-avatar-img">
                                    @else
                                        <span>{{ strtoupper(substr($agencyDisplayName, 0, 1)) }}</span>
                                    @endif
                                    <span class="ag-verified-badge-pill" title="KYC & Legal Verified">
                                        <i class="fas fa-check"></i>
                                    </span>
                                </div>

                                <div class="ag-info-body">
                                    <div class="ag-meta-tags">
                                        @if($agency->is_featured_agency)
                                            <span class="ag-tag-featured">
                                                <i class="fas fa-crown text-amber-500"></i> Featured
                                            </span>
                                        @endif
                                        <span class="ag-tag-kyc">
                                            <i class="fas fa-shield-halved"></i> KYC Verified
                                        </span>
                                        @if($primaryCity)
                                            <span class="ag-tag-city">
                                                <i class="fas fa-location-dot text-rose-500"></i> {{ $primaryCity }}
                                            </span>
                                        @endif
                                    </div>

                                    <h3 class="ag-title">
                                        <a href="{{ route('agency.show', $agency) }}" title="{{ $agencyDisplayName }}">
                                            {{ $agencyDisplayName }}
                                        </a>
                                    </h3>

                                    <div class="ag-agent-line">
                                        <i class="fas fa-user-tie text-emerald-600 text-xs"></i>
                                        <span class="ag-agent-name">{{ $agency->name }}</span>
                                        <span class="text-slate-300">•</span>
                                        <span class="text-emerald-700 font-semibold text-xs">Authorized Consultant</span>
                                    </div>

                                    @if($agency->broker_license)
                                        <div class="ag-rera-pill">
                                            <i class="fas fa-id-card"></i>
                                            <span>RERA: {{ $agency->broker_license }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Address Line -->
                            <div class="ag-address-line">
                                <i class="fas fa-building text-slate-400 text-xs flex-shrink-0"></i>
                                <span>{{ $agency->agency_address ?: 'Authorized Real Estate Consultant · ' . ($primaryCity ?: 'Indore & MP') }}</span>
                            </div>

                            <!-- 2 Metrics Boxes -->
                            <div class="ag-metrics-row">
                                <div class="ag-metric-box">
                                    <span class="ag-metric-lbl">Active Portfolio</span>
                                    <span class="ag-metric-val">
                                        <i class="fas fa-house-chimney text-emerald-600"></i>
                                        <span>{{ $activeCount }} {{ Str::plural('Listing', $activeCount) }}</span>
                                    </span>
                                </div>

                                <div class="ag-metric-box">
                                    <span class="ag-metric-lbl">Client Trust Rating</span>
                                    <span class="ag-metric-val">
                                        <i class="fas fa-star text-amber-500"></i>
                                        <span>{{ number_format($agency->broker_rating ?: 5.0, 1) }}</span>
                                        <span style="font-size: 11px; color: #94a3b8; font-weight: 600;">
                                            ({{ $agency->broker_reviews_count }} {{ Str::plural('Review', $agency->broker_reviews_count) }})
                                        </span>
                                    </span>
                                </div>
                            </div>

                            <!-- Mini Property Showcase Strip -->
                            <div class="ag-preview-section">
                                <div class="ag-preview-header">
                                    <span><i class="fas fa-layer-group text-emerald-600 mr-1"></i> Featured Portfolio Showcase</span>
                                    @if($activeCount > 3)
                                        <span style="font-size: 11px; color: var(--primary, #059669); font-weight: 700;">+{{ $activeCount - 3 }} more</span>
                                    @endif
                                </div>

                                @if($previewListings->count() > 0)
                                    <div class="ag-preview-grid">
                                        @foreach($previewListings as $pItem)
                                            <a href="{{ route('rooms.show', $pItem) }}" class="ag-preview-card" title="{{ $pItem->title }}">
                                                <div class="ag-preview-img-wrap">
                                                    <img src="{{ $pItem->photo_url }}" alt="{{ $pItem->title }}" class="ag-preview-img" loading="lazy" onerror="this.src='{{ asset('assets/images/default-room.svg') }}'">
                                                    <div class="ag-preview-price">
                                                        @if($pItem->isForSell())
                                                            {{ $pItem->displayPrice() }}
                                                        @else
                                                            ₹{{ number_format($pItem->rent) }}/m
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="ag-preview-title">{{ $pItem->title }}</div>
                                            </a>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="ag-preview-empty">
                                        <i class="fas fa-circle-check text-emerald-500 mr-1"></i> Verified Partner • Welcoming New Client Inquiries
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Card Action Buttons -->
                        <div class="ag-card-actions">
                            <a href="{{ route('agency.show', $agency) }}" class="ag-btn-portfolio">
                                <span>{{ $activeCount > 0 ? 'View Portfolio (' . $activeCount . ')' : 'View Profile' }}</span>
                                <i class="fas fa-arrow-right text-xs"></i>
                            </a>

                            @if($waLink)
                                <a href="{{ $waLink }}" target="_blank" rel="noopener" class="ag-btn-wa" title="Instant Chat on WhatsApp">
                                    <i class="fa-brands fa-whatsapp text-base"></i>
                                    <span>WhatsApp</span>
                                </a>
                            @endif

                            @if(!empty($rawPhone))
                                <a href="tel:{{ $rawPhone }}" class="ag-btn-call" title="Call Consultant">
                                    <i class="fas fa-phone"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            @if($agencies->hasPages())
                <div style="margin-top: 2.5rem; display: flex; justify-content: center;">
                    {{ $agencies->links() }}
                </div>
            @endif
        @else
            <!-- Elegant Empty State -->
            <div style="background: #ffffff; border: 1.5px solid #e2e8f0; border-radius: 24px; padding: 3.5rem 1.5rem; text-align: center; max-width: 520px; margin: 2rem auto; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05);">
                <div style="width: 64px; height: 64px; border-radius: 20px; background: rgba(var(--primary-rgb, 16, 185, 129), 0.1); color: var(--primary, #059669); display: flex; align-items: center; justify-content: center; margin: 0 auto 1.25rem; font-size: 28px;">
                    <i class="fas fa-building-circle-xmark"></i>
                </div>
                <h3 style="font-size: 19px; font-weight: 900; color: #0f172a; margin: 0 0 8px;">No Verified Agencies Found</h3>
                <p style="font-size: 13.5px; color: #64748b; margin: 0 0 1.5rem; line-height: 1.5;">
                    We couldn't find any agencies matching your search criteria. Try removing filters or searching for another city.
                </p>
                <a href="{{ route('agencies.index') }}" class="ag-btn-submit" style="text-decoration: none; display: inline-flex;">
                    <i class="fas fa-rotate-left"></i>
                    <span>Reset All Filters</span>
                </a>
            </div>
        @endif

    </main>

    <!-- ===== TRUST & VALUE PROPOSITION SECTION ===== -->
    <section class="ag-trust-strip">
        <div class="ag-trust-box">
            <div class="ag-trust-heading">
                <span class="ag-pill-badge" style="background: rgba(var(--primary-rgb, 16, 185, 129), 0.1); border-color: #a7f3d0; color: var(--primary-dark, #047857);">
                    <i class="fas fa-shield-halved"></i>
                    <span>Guaranteed Safe &amp; Direct</span>
                </span>
                <h3>Why Connect via Verified Agencies?</h3>
                <p>We eliminate middleman paywalls, high markups, and unverified brokers so you get genuine properties faster.</p>
            </div>

            <div class="ag-trust-features-grid">
                <div class="ag-trust-feature-col">
                    <div class="ag-trust-icon-box" style="background: rgba(var(--primary-rgb, 16, 185, 129), 0.1); color: var(--primary, #059669);">
                        <i class="fas fa-shield-check"></i>
                    </div>
                    <h4>100% Identity &amp; RERA Verified</h4>
                    <p>Every listed consultant undergoes strict KYC verification, Aadhaar/business documentation, and RERA registration audits.</p>
                </div>

                <div class="ag-trust-feature-col">
                    <div class="ag-trust-icon-box" style="background: #fffbeb; color: #d97706;">
                        <i class="fas fa-lock-open"></i>
                    </div>
                    <h4>Zero Unlock Fees or Paywalls</h4>
                    <p>Never pay coins or subscription packages to contact agents. Phone numbers and direct WhatsApp links are 100% unlocked.</p>
                </div>

                <div class="ag-trust-feature-col">
                    <div class="ag-trust-icon-box" style="background: #eff6ff; color: #2563eb;">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <h4>Direct WhatsApp &amp; Site Visits</h4>
                    <p>Get instant property photos, real-time videos, coordinate physical site inspections, and negotiate transparently.</p>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection

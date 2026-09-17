<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $room->title }} - Official Property Brochure | {{ \App\Models\Setting::get('website_name', 'ApnaNest') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #3730a3;
            --emerald: #059669;
            --slate-900: #0f172a;
            --slate-700: #334155;
            --slate-500: #64748b;
            --slate-200: #e2e8f0;
            --slate-100: #f1f5f9;
            --slate-50: #f8fafc;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            color: var(--slate-900);
            background: #e2e8f0;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        /* Top Action Bar (Screen Only) */
        .no-print-bar {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: #1e293b;
            color: #fff;
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .no-print-bar .title {
            font-size: 14px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .no-print-bar .actions {
            display: flex;
            gap: 12px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
        }

        .btn-primary {
            background: #4f46e5;
            color: #fff;
        }
        .btn-primary:hover {
            background: #4338ca;
        }

        .btn-light {
            background: rgba(255, 255, 255, 0.15);
            color: #fff;
        }
        .btn-light:hover {
            background: rgba(255, 255, 255, 0.25);
        }

        /* Printable Sheet Container */
        .sheet-container {
            max-width: 860px;
            margin: 32px auto;
            background: #fff;
            padding: 36px 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            border-radius: 8px;
            position: relative;
        }

        /* Header */
        .brochure-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 20px;
            border-bottom: 2px solid var(--slate-200);
            margin-bottom: 20px;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand-logo .logo-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 20px;
        }

        .brand-name {
            font-size: 24px;
            font-weight: 900;
            color: var(--slate-900);
            letter-spacing: -0.5px;
        }

        .brand-name span {
            color: #4f46e5;
        }

        .meta-stamp {
            text-align: right;
            font-size: 11px;
            color: var(--slate-500);
        }

        .meta-ref {
            font-weight: 800;
            color: var(--slate-900);
            font-size: 13px;
        }

        /* Property Headline */
        .prop-headline {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 16px;
        }

        .prop-title {
            font-size: 22px;
            font-weight: 800;
            color: var(--slate-900);
            line-height: 1.3;
            margin-bottom: 6px;
        }

        .prop-location {
            font-size: 13px;
            color: var(--slate-500);
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .price-badge-box {
            text-align: right;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 10px 16px;
            border-radius: 12px;
            min-width: 180px;
        }

        .price-amount {
            font-size: 24px;
            font-weight: 900;
            color: #059669;
            line-height: 1.1;
        }

        .price-sub {
            font-size: 11px;
            color: var(--slate-500);
            font-weight: 600;
            margin-top: 2px;
        }

        /* Badge Pills */
        .badges-row {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 18px;
        }

        .pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
        }

        .pill-verified {
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
        }

        .pill-purpose {
            background: #eef2ff;
            color: #4338ca;
            border: 1px solid #c7d2fe;
            text-transform: uppercase;
        }

        .pill-broker {
            background: #fffbeb;
            color: #b45309;
            border: 1px solid #fde68a;
        }

        /* Gallery Grid */
        .gallery-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            grid-gap: 8px;
            margin-bottom: 20px;
            height: 240px;
            border-radius: 10px;
            overflow: hidden;
        }

        .gallery-grid .main-photo {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .gallery-grid .sub-photo {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Key Specifications Table */
        .section-title {
            font-size: 14px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--slate-900);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 6px;
            border-bottom: 1px solid var(--slate-200);
            padding-bottom: 6px;
        }

        .specs-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            grid-gap: 10px;
            margin-bottom: 20px;
        }

        .spec-card {
            background: var(--slate-50);
            border: 1px solid var(--slate-200);
            border-radius: 8px;
            padding: 8px 10px;
        }

        .spec-label {
            font-size: 10px;
            text-transform: uppercase;
            font-weight: 700;
            color: var(--slate-500);
            display: block;
            margin-bottom: 2px;
        }

        .spec-value {
            font-size: 13px;
            font-weight: 800;
            color: var(--slate-900);
            line-height: 1.2;
        }

        /* Amenities Grid */
        .amenities-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            grid-gap: 8px;
            margin-bottom: 20px;
        }

        .amenity-item {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            font-weight: 600;
            color: var(--slate-700);
            background: #fff;
            border: 1px solid var(--slate-200);
            padding: 6px 10px;
            border-radius: 6px;
        }

        .amenity-item i {
            color: #4f46e5;
            font-size: 12px;
            width: 14px;
            text-align: center;
        }

        /* Description */
        .description-box {
            font-size: 12px;
            color: var(--slate-700);
            background: var(--slate-50);
            border: 1px solid var(--slate-200);
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 20px;
            line-height: 1.6;
        }

        /* Footer & Contact & QR Section */
        .contact-qr-section {
            display: grid;
            grid-template-columns: 1fr 180px;
            grid-gap: 20px;
            background: #f8fafc;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px 20px;
            margin-top: 10px;
            page-break-inside: avoid;
        }

        .contact-info .contact-heading {
            font-size: 11px;
            text-transform: uppercase;
            font-weight: 800;
            color: #4f46e5;
            margin-bottom: 4px;
        }

        .contact-info .name {
            font-size: 16px;
            font-weight: 800;
            color: var(--slate-900);
        }

        .contact-info .role-type {
            font-size: 12px;
            color: var(--slate-500);
            font-weight: 600;
            margin-bottom: 8px;
        }

        .contact-info .details-list {
            font-size: 12px;
            color: var(--slate-700);
            line-height: 1.6;
        }

        .contact-info .details-list strong {
            color: var(--slate-900);
        }

        .qr-box {
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border-left: 1px solid #e2e8f0;
            padding-left: 16px;
        }

        .qr-img {
            width: 110px;
            height: 110px;
            border: 1px solid var(--slate-200);
            border-radius: 8px;
            background: #fff;
            padding: 4px;
        }

        .qr-caption {
            font-size: 9px;
            color: var(--slate-500);
            font-weight: 700;
            margin-top: 6px;
            line-height: 1.2;
            text-align: center;
        }

        /* Disclaimer */
        .brochure-disclaimer {
            margin-top: 16px;
            font-size: 9px;
            color: #94a3b8;
            text-align: center;
            line-height: 1.4;
        }

        /* PRINT STYLES */
        @media print {
            body {
                background: #fff !important;
                color: #000 !important;
            }

            .no-print-bar {
                display: none !important;
            }

            .sheet-container {
                max-width: 100% !important;
                margin: 0 !important;
                padding: 10mm 12mm !important;
                box-shadow: none !important;
                border-radius: 0 !important;
            }

            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .gallery-grid {
                height: 200px !important;
            }

            .contact-qr-section {
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body>

    {{-- Top Floating Action Bar for Web Visitors --}}
    <div class="no-print-bar">
        <div class="title">
            <i class="fas fa-file-invoice text-indigo-400"></i>
            <span>Official Property Factsheet & Brochure</span>
        </div>
        <div class="actions">
            <a href="{{ route('rooms.show', $room->slug ?: $room->id) }}" class="btn btn-light">
                <i class="fas fa-arrow-left"></i> Back to Property
            </a>
            <button onclick="window.print()" class="btn btn-primary">
                <i class="fas fa-print"></i> Print / Save as PDF
            </button>
        </div>
    </div>

    {{-- Printable Sheet (A4 Optimized) --}}
    <div class="sheet-container">
        {{-- Header --}}
        <header class="brochure-header">
            <div class="brand-logo">
                <div class="logo-icon">
                    <i class="fas fa-house-chimney"></i>
                </div>
                <div>
                    <div class="brand-name">{{ \App\Models\Setting::get('website_name', 'ApnaNest') }}<span>.in</span></div>
                    <p style="font-size: 10px; color: var(--slate-500); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Verified Real Estate Marketplace</p>
                </div>
            </div>
            <div class="meta-stamp">
                <div class="meta-ref">PROP ID: #{{ str_pad($room->id, 5, '0', STR_PAD_LEFT) }}</div>
                <div>Date: {{ date('d M Y') }}</div>
                <div>City: {{ $room->city }}</div>
            </div>
        </header>

        {{-- Property Headline & Pricing --}}
        <div class="prop-headline">
            <div style="flex: 1;">
                <div class="badges-row">
                    <span class="pill pill-purpose">{{ $room->isForSell() ? 'For Sale' : 'For Rent' }}</span>
                    <span class="pill pill-verified"><i class="fas fa-check-circle"></i> Verified Listing</span>
                    @if($room->listing_type === 'broker')
                        <span class="pill pill-broker"><i class="fas fa-user-tie"></i> Certified Agent Listing</span>
                    @else
                        <span class="pill pill-verified"><i class="fas fa-handshake"></i> Direct Owner (Zero Brokerage)</span>
                    @endif
                </div>

                <h1 class="prop-title">{{ $room->title }}</h1>
                <p class="prop-location">
                    <i class="fas fa-location-dot text-rose-500"></i>
                    {{ $room->address ?: ($room->landmarks ? implode(', ', array_slice($room->landmarks, 0, 2)) : $room->city) }}, {{ $room->city }}
                </p>
            </div>

            <div class="price-badge-box">
                @if($room->isForSell())
                    <div class="price-amount">₹{{ $room->displayPrice() }}</div>
                    @if($room->ratePerSqft())
                        <div class="price-sub">₹{{ number_format($room->ratePerSqft()) }} / sq.ft</div>
                    @else
                        <div class="price-sub">Negotiable Sale Price</div>
                    @endif
                @else
                    <div class="price-amount">₹{{ number_format($room->rent) }}<span style="font-size: 13px; font-weight: 600; color: var(--slate-500);">/mo</span></div>
                    <div class="price-sub">Deposit: {{ $room->deposit ? '₹' . number_format($room->deposit) : 'Nil / Negotiable' }}</div>
                @endif
            </div>
        </div>

        {{-- Photos Collage --}}
        @php
            $photos = $room->photos ?: [];
            if (empty($photos) && $room->photo) {
                $photos = [$room->photo];
            }
            $displayPhotos = array_slice($photos, 0, 3);
        @endphp

        @if(!empty($displayPhotos))
            <div class="gallery-grid">
                @foreach($displayPhotos as $index => $photoPath)
                    @php
                        $photoUrl = \Illuminate\Support\Str::startsWith($photoPath, ['http://', 'https://'])
                            ? $photoPath
                            : asset('storage/' . $photoPath);
                    @endphp
                    <img src="{{ $photoUrl }}"
                         alt="{{ $room->title }} photo {{ $index + 1 }}"
                         class="{{ $index === 0 ? 'main-photo' : 'sub-photo' }}"
                         loading="eager">
                @endforeach
            </div>
        @endif

        {{-- Key Specifications Table --}}
        <div class="section-title">
            <i class="fas fa-list-check text-indigo-600"></i> Property Specifications & Overview
        </div>

        <div class="specs-grid">
            <div class="spec-card">
                <span class="spec-label">Property Type</span>
                <span class="spec-value">{{ $room->propertyType->name ?? $room->type ?? 'Apartment' }}</span>
            </div>
            <div class="spec-card">
                <span class="spec-label">Built-up / Area</span>
                <span class="spec-value">{{ $room->area_sqft ? number_format((float)$room->area_sqft) . ' sq.ft' : 'Standard' }}</span>
            </div>
            <div class="spec-card">
                <span class="spec-label">Furnishing</span>
                <span class="spec-value">{{ ucfirst($room->furnishingOption->name ?? $room->furnishing ?? 'Unfurnished') }}</span>
            </div>
            <div class="spec-card">
                <span class="spec-label">Available For</span>
                <span class="spec-value">{{ $room->isForSell() ? ($room->ownership_type ?: 'Freehold') : $room->tenantTypeLabel() }}</span>
            </div>

            @if($room->feature('carpet_area'))
                <div class="spec-card">
                    <span class="spec-label">Carpet Area</span>
                    <span class="spec-value">{{ number_format($room->feature('carpet_area')) }} sq.ft</span>
                </div>
            @endif

            @if($room->feature('bathrooms', $room->bathrooms))
                <div class="spec-card">
                    <span class="spec-label">Bathrooms</span>
                    <span class="spec-value">{{ $room->feature('bathrooms', $room->bathrooms) }} Baths</span>
                </div>
            @endif

            @if($room->feature('balconies', $room->balconies))
                <div class="spec-card">
                    <span class="spec-label">Balconies</span>
                    <span class="spec-value">{{ $room->feature('balconies', $room->balconies) }} Balconies</span>
                </div>
            @endif

            @if($room->feature('floor_no') !== null)
                <div class="spec-card">
                    <span class="spec-label">Floor</span>
                    <span class="spec-value">{{ $room->feature('floor_no') }} of {{ $room->feature('total_floors', 4) }}</span>
                </div>
            @endif

            @if($room->feature('facing'))
                <div class="spec-card">
                    <span class="spec-label">Facing Direction</span>
                    <span class="spec-value">{{ ucfirst($room->feature('facing')) }}</span>
                </div>
            @endif

            @if($room->feature('rera_id'))
                <div class="spec-card" style="border-color: #a7f3d0; background: #f0fdf4;">
                    <span class="spec-label" style="color: #047857;">RERA Reg. ID</span>
                    <span class="spec-value" style="color: #065f46;">{{ $room->feature('rera_id') }}</span>
                </div>
            @endif

            @if($room->isForSell())
                <div class="spec-card" style="background:#f0fdf4; border-color:#a7f3d0;">
                    <span class="spec-label" style="color:#047857;">Mortgage Status</span>
                    <span class="spec-value" style="color:#065f46;">{{ $room->feature('existing_loan_status') === 'active_loan' ? 'Active Bank Loan' : '100% Clear Title' }}</span>
                </div>
                <div class="spec-card">
                    <span class="spec-label">Bank Loan</span>
                    <span class="spec-value">{{ $room->feature('bank_loan_available', true) ? 'Up to ' . $room->feature('max_loan_pct', 80) . '% Available' : 'Cash Deal Only' }}</span>
                </div>
            @endif
        </div>

        {{-- Amenities --}}
        @if(!empty($room->amenities))
            <div class="section-title">
                <i class="fas fa-sparkles text-amber-500"></i> Amenities & Facilities
            </div>
            <div class="amenities-grid">
                @foreach(array_slice($room->amenities, 0, 12) as $amenity)
                    <div class="amenity-item">
                        <i class="fas fa-circle-check"></i>
                        <span>{{ ucwords(str_replace('_', ' ', $amenity)) }}</span>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- Description --}}
        @if($room->description)
            <div class="section-title">
                <i class="fas fa-align-left text-slate-600"></i> Property Details
            </div>
            <div class="description-box">
                {{ \Illuminate\Support\Str::limit(strip_tags($room->description), 400) }}
            </div>
        @endif

        {{-- Verified Contact Card & Mobile Scan QR Code --}}
        @php
            $livePropertyUrl = route('rooms.show', $room->slug ?: $room->id);
            // Dynamic QR code generated for live scanning
            $qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=" . urlencode($livePropertyUrl);
            $ownerName = $room->owner ? $room->owner->name : 'Property Manager';
            $agencyName = $room->owner && $room->owner->agency_name ? $room->owner->agency_name : null;
        @endphp

        <div class="contact-qr-section">
            <div class="contact-info">
                <div class="contact-heading">Verified Point of Contact</div>
                <div class="name">{{ $agencyName ?: $ownerName }}</div>
                <div class="role-type">{{ $room->listing_type === 'broker' ? 'Authorized Real Estate Advisor' : 'Property Homeowner' }}</div>

                <div class="details-list">
                    @if($isUnlocked && $room->owner && $room->owner->phone)
                        <div><strong>Contact Number:</strong> {{ $room->owner->phone }}</div>
                    @else
                        <div><strong>Contact Number:</strong> +91 ••••• ••••• (Protected)</div>
                        <div style="font-size: 10px; color: var(--slate-500); margin-top: 2px;">
                            <i class="fas fa-shield-alt text-emerald-600"></i> Scan the QR code or visit ApnaNest to unlock direct mobile connection.
                        </div>
                    @endif

                    @if($room->owner && $room->owner->broker_license)
                        <div><strong>License / Reg:</strong> {{ $room->owner->broker_license }}</div>
                    @endif

                    @if(!empty($room->landmarks))
                        <div style="margin-top: 4px;"><strong>Nearest Landmarks:</strong> {{ implode(' • ', array_slice($room->landmarks, 0, 3)) }}</div>
                    @endif
                </div>
            </div>

            <div class="qr-box">
                <img src="{{ $qrUrl }}" alt="Scan for Live Details" class="qr-img" loading="eager">
                <div class="qr-caption">
                    Scan with Phone Camera to View Live Listing & Video Tour
                </div>
            </div>
        </div>

        {{-- Disclaimer Footer --}}
        <footer class="brochure-disclaimer">
            Information provided is verified and compiled by {{ \App\Models\Setting::get('website_name', 'ApnaNest') }} as of {{ date('M Y') }}.<br>
            All properties are subject to prior sale, lease, or availability withdrawal. Visit <strong>{{ url('/') }}</strong> for real-time status.
        </footer>
    </div>

</body>
</html>

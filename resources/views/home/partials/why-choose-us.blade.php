@php
    $wVal = fn (string $k, string $d = '') => ($v = trim((string) \App\Models\Setting::get($k))) !== '' ? $v : $d;
    $whyEnabled = (string) \App\Models\Setting::get('home_why_enabled', '1') === '1';
    $whyRentOn = \App\Models\Setting::isRentEnabled();
    $whySellOn = \App\Models\Setting::isSellEnabled();
    $whyColoniesOn = \App\Models\Setting::isColoniesEnabled();
    $whyDefaultSubtitle = collect([
        $whyRentOn ? 'renting' : null,
        $whySellOn ? 'buying' : null,
        $whyColoniesOn ? 'exploring townships' : null,
    ])->filter()->join(', ');
    $whyDefaultSubtitle = $whyDefaultSubtitle !== ''
        ? "We make finding, {$whyDefaultSubtitle} simple, transparent and zero-hassle."
        : 'We make finding verified properties simple, transparent and zero-hassle.';
    $whyDefaultPortfolio = collect([
        $whyRentOn ? 'Single Rooms, PGs & Rental Flats' : null,
        $whySellOn ? 'Houses & Villas for Sale' : null,
        $whyColoniesOn ? 'RERA Approved Plots & Townships' : null,
    ])->filter()->join(', ');
    $whyCards = [
        [1, 'fa-shield-halved', 'bg-emerald-50 text-emerald-600 border border-emerald-200', '100% Verified', 'Authentic listings audited with genuine photos & real location checks.'],
        [2, 'fa-handshake-slash', 'bg-teal-50 text-teal-600 border border-teal-200', 'Zero Brokerage', 'Connect directly with property owners and save heavy commission fees.'],
        [3, 'fa-lock', 'bg-purple-50 text-purple-600 border border-purple-200', 'Secure & Safe', 'Direct verified WhatsApp & phone contacts with zero spam or privacy leaks.'],
        [4, 'fa-headset', 'bg-sky-50 text-sky-600 border border-sky-200', '24/7 Assistance', 'Our local support team is always ready to assist your property search.'],
        [5, 'fa-cubes', 'bg-amber-50 text-amber-600 border border-amber-200', 'Wide Portfolio', $whyDefaultPortfolio ?: 'Verified properties tailored to your city.'],
    ];
@endphp
@if($whyEnabled)
<section class="market-section py-14 bg-slate-50/70 border-y border-slate-200/80">
    <div class="market-wrap">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-extrabold uppercase tracking-wider border border-emerald-200">
                <i class="fas fa-shield-halved text-emerald-600"></i> {{ $wVal('home_why_badge', 'Why Choose Us') }}
            </span>
            <h2 class="text-2xl sm:text-3xl font-black text-slate-900 mt-2.5 tracking-tight">
                {{ $wVal('home_why_title', 'Your Trusted Real Estate Partner') }} @if(!empty($displayCity))in {{ $displayCity }}@endif
            </h2>
            <p class="text-sm text-slate-600 mt-2 font-medium">{{ $wVal('home_why_subtitle', $whyDefaultSubtitle) }}</p>
        </div>

        <div class="why-choose-grid">
            @foreach($whyCards as [$wIdx, $wIcon, $wIconCls, $wDefTitle, $wDefDesc])
                <div class="why-card">
                    <div class="why-icon-box {{ $wIconCls }}">
                        <i class="fas {{ $wIcon }}"></i>
                    </div>
                    <h3 class="why-title">{{ $wVal("home_why_{$wIdx}_title", $wDefTitle) }}</h3>
                    <p class="why-desc">{{ $wVal("home_why_{$wIdx}_desc", $wDefDesc) }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

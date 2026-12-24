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
        ? "Transparent, direct, and verified {$whyDefaultSubtitle} without broker spam."
        : 'Transparent, direct, and verified property discovery.';
    $trustItems = [
        [1, 'fa-shield-halved', '100% Verified', 'Ground-checked listings with real photos.'],
        [2, 'fa-handshake-slash', 'Zero Brokerage', 'Connect directly and skip commissions.'],
        [3, 'fa-lock', 'Private & Safe', 'Verified contacts with zero spam calls.'],
        [4, 'fa-headset', 'Local Support', 'Dedicated help whenever you need it.'],
    ];
@endphp
@if($whyEnabled)
<section class="apna-section apna-section-dark">
    <div class="market-wrap">
        <div class="apna-dark-head">
            <h2>{{ $wVal('home_why_title', 'Built for stress-free moving') }} @if(!empty($displayCity))in {{ $displayCity }}@endif</h2>
            <p>{{ $wVal('home_why_subtitle', $whyDefaultSubtitle) }}</p>
        </div>

        <div class="apna-dark-grid">
            @foreach($trustItems as [$wIdx, $wIcon, $wDefTitle, $wDefDesc])
                <div class="apna-dark-item">
                    <span class="apna-dark-icon"><i class="fas {{ $wIcon }}"></i></span>
                    <div>
                        <h3>{{ $wVal("home_why_{$wIdx}_title", $wDefTitle) }}</h3>
                        <p>{{ $wVal("home_why_{$wIdx}_desc", $wDefDesc) }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

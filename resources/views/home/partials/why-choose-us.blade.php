@php
    $wVal = fn (string $k, string $d = '') => ($v = trim((string) \App\Models\Setting::get($k))) !== '' ? $v : $d;
    $whyEnabled = (string) \App\Models\Setting::get('home_why_enabled', '1') === '1';
    $whyTitle = $wVal('home_why_title', 'Built for stress-free moving');
    $whySubtitle = $wVal('home_why_subtitle', '');
    $dynamicFeatures = isset($homeFeatures) ? $homeFeatures->take(4) : collect();
@endphp
@if($whyEnabled && $dynamicFeatures->isNotEmpty())
<section class="apna-section apna-section-dark">
    <div class="market-wrap">
        <div class="apna-dark-head">
            <h2>{{ $whyTitle }} @if(!empty($displayCity))in {{ $displayCity }}@endif</h2>
            @if($whySubtitle !== '')
                <p>{{ $whySubtitle }}</p>
            @endif
        </div>

        <div class="apna-dark-grid">
            @foreach($dynamicFeatures as $feature)
                <div class="apna-dark-item">
                    <span class="apna-dark-icon"><i class="fas {{ $feature->icon ?: 'fa-check-circle' }}"></i></span>
                    <div>
                        <h3>{{ $feature->title }}</h3>
                        <p>{{ $feature->description }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

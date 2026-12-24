@php
    $bRentOn = \App\Models\Setting::isRentEnabled();
    $bSellOn = \App\Models\Setting::isSellEnabled();
    $bCity = $displayCity ?? null;

    $budgetBands = [];
    if ($bRentOn) {
        $budgetBands = [
            ['range' => 'Under ₹7,000 /mo', 'params' => ['purpose' => 'rent', 'max_rent' => 7000], 'icon' => 'fa-wallet'],
            ['range' => '₹7,000 – ₹12,000 /mo', 'params' => ['purpose' => 'rent', 'min_rent' => 7000, 'max_rent' => 12000], 'icon' => 'fa-house-user'],
            ['range' => '₹12,000 – ₹20,000 /mo', 'params' => ['purpose' => 'rent', 'min_rent' => 12000, 'max_rent' => 20000], 'icon' => 'fa-people-roof'],
            ['range' => '₹20,000+ /mo', 'params' => ['purpose' => 'rent', 'min_rent' => 20000], 'icon' => 'fa-building'],
        ];
    } elseif ($bSellOn) {
        $budgetBands = [
            ['range' => 'Under ₹25 Lakh', 'params' => ['purpose' => 'sell', 'max_price' => 2500000], 'icon' => 'fa-key'],
            ['range' => '₹25L – ₹50L', 'params' => ['purpose' => 'sell', 'min_price' => 2500000, 'max_price' => 5000000], 'icon' => 'fa-building'],
            ['range' => '₹50L – ₹1 Cr', 'params' => ['purpose' => 'sell', 'min_price' => 5000000, 'max_price' => 10000000], 'icon' => 'fa-house-chimney'],
            ['range' => '₹1 Cr+', 'params' => ['purpose' => 'sell', 'min_price' => 10000000], 'icon' => 'fa-gem'],
        ];
    }
@endphp

@if(!empty($budgetBands))
<section class="apna-section apna-section-light">
    <div class="market-wrap">
        <div class="apna-section-head">
            <div>
                <h2 class="apna-heading">Shop by your monthly budget</h2>
                <p class="apna-subheading">Find properties in your ideal price tier</p>
            </div>
        </div>
        <div class="apna-budget-grid">
            @foreach($budgetBands as $band)
                <a href="{{ route('rooms.index', array_filter(array_merge(['city' => $bCity], $band['params']))) }}" class="apna-budget-card apna-budget-compact">
                    <i class="fas {{ $band['icon'] }} apna-budget-glyph"></i>
                    <strong class="apna-budget-range">{{ $band['range'] }}</strong>
                    <span class="apna-budget-arrow-box"><i class="fas fa-arrow-right"></i></span>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="apna-section apna-section-light" style="padding-top: 8px;">
    <div class="market-wrap">
        <div class="apna-section-head">
            <div>
                <h2 class="apna-heading">How it works in 3 simple steps</h2>
            </div>
        </div>
        <div class="apna-steps-grid">
            <div class="apna-step-card apna-step-inline">
                <span class="apna-step-num">01</span>
                <span class="apna-step-slash">/</span>
                <div>
                    <h3>Browse Curated Homes</h3>
                    <p>Explore verified rentals matching your criteria.</p>
                </div>
            </div>
            <div class="apna-step-card apna-step-inline">
                <span class="apna-step-num">02</span>
                <span class="apna-step-slash">/</span>
                <div>
                    <h3>Inspect &amp; Shortlist</h3>
                    <p>Compare amenities, localities, and real photos easily.</p>
                </div>
            </div>
            <div class="apna-step-card apna-step-inline">
                <span class="apna-step-num">03</span>
                <span class="apna-step-slash">/</span>
                <div>
                    <h3>Move in Stress-Free</h3>
                    <p>Connect directly with verified hosts and finalize smoothly.</p>
                </div>
            </div>
        </div>
    </div>
</section>

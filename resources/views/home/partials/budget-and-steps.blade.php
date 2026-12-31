@php
    $bRentOn = \App\Models\Setting::isRentEnabled();
    $bSellOn = \App\Models\Setting::isSellEnabled();
    $bCity = $cityContext['activeCityName'] ?? $displayCity ?? null;

    $budgetTitle = trim((string) \App\Models\Setting::get('home_budget_title', 'Browse by monthly budget'));
    if (stripos($budgetTitle, 'Shop by') === 0) {
        $budgetTitle = 'Browse by monthly budget';
    }
    $budgetSubtitle = trim((string) \App\Models\Setting::get('home_budget_subtitle', 'Find properties in your ideal price tier'));
    $budgetBands = [];

    $customBands = json_decode((string) \App\Models\Setting::get('home_budget_bands', '[]'), true);
    if (is_array($customBands) && !empty($customBands)) {
        $budgetBands = $customBands;
    } elseif ($bRentOn || $bSellOn) {
        $purpose = $bRentOn ? 'rent' : 'sell';
        $col = $bRentOn ? 'rent' : 'price';
        $rangeQuery = fn (?string $city) => \App\Models\Room::publicVisible()
            ->where('purpose', $purpose)
            ->when($city, fn ($q) => $q->where('city', 'like', '%' . $city . '%'))
            ->where($col, '>', 0);

        $minVal = (int) $rangeQuery($bCity)->min($col);
        $maxVal = (int) $rangeQuery($bCity)->max($col);

        if ($minVal === 0 || $maxVal === 0) {
            $minVal = (int) $rangeQuery(null)->min($col);
            $maxVal = (int) $rangeQuery(null)->max($col);
        }

        if ($minVal > 0 && $maxVal > 0) {
            if ($bRentOn) {
                $q1 = max(3000, (int) (ceil(($minVal + ($maxVal - $minVal) * 0.25) / 1000) * 1000));
                $q2 = (int) (ceil(($minVal + ($maxVal - $minVal) * 0.55) / 1000) * 1000);
                $q3 = (int) (ceil(($minVal + ($maxVal - $minVal) * 0.85) / 1000) * 1000);
                $budgetBands = [
                    ['range' => 'Under ₹' . number_format($q1) . ' /mo', 'params' => ['purpose' => 'rent', 'max_rent' => $q1], 'icon' => 'fa-wallet'],
                    ['range' => '₹' . number_format($q1) . ' – ₹' . number_format($q2) . ' /mo', 'params' => ['purpose' => 'rent', 'min_rent' => $q1, 'max_rent' => $q2], 'icon' => 'fa-house-user'],
                    ['range' => '₹' . number_format($q2) . ' – ₹' . number_format($q3) . ' /mo', 'params' => ['purpose' => 'rent', 'min_rent' => $q2, 'max_rent' => $q3], 'icon' => 'fa-people-roof'],
                    ['range' => '₹' . number_format($q3) . '+ /mo', 'params' => ['purpose' => 'rent', 'min_rent' => $q3], 'icon' => 'fa-building'],
                ];
            } else {
                $budgetBands = [
                    ['range' => 'Under ₹' . number_format(round($maxVal * 0.35 / 100000) * 100000), 'params' => ['purpose' => 'sell', 'max_price' => (int) round($maxVal * 0.35)], 'icon' => 'fa-key'],
                    ['range' => '₹' . number_format(round($maxVal * 0.35 / 100000) * 100000) . ' – ₹' . number_format(round($maxVal * 0.70 / 100000) * 100000), 'params' => ['purpose' => 'sell', 'min_price' => (int) round($maxVal * 0.35), 'max_price' => (int) round($maxVal * 0.70)], 'icon' => 'fa-building'],
                    ['range' => '₹' . number_format(round($maxVal * 0.70 / 100000) * 100000) . '+', 'params' => ['purpose' => 'sell', 'min_price' => (int) round($maxVal * 0.70)], 'icon' => 'fa-gem'],
                ];
            }
        }
    }

    $hiwTitle = trim((string) \App\Models\Setting::get('home_hiw_title', 'How it works in 3 simple steps'));
    $seekerSteps = isset($hiwItems['seeker_step']) ? $hiwItems['seeker_step']->take(3) : collect();
@endphp

@if(!empty($budgetBands))
<section class="apna-section apna-section-light">
    <div class="market-wrap">
        <div class="apna-section-head">
            <div>
                <h2 class="apna-heading">{{ $budgetTitle }}</h2>
                @if($budgetSubtitle !== '')
                    <p class="apna-subheading">{{ $budgetSubtitle }}</p>
                @endif
            </div>
        </div>
        <div class="apna-budget-grid">
            @foreach($budgetBands as $band)
                <a href="{{ route('rooms.index', array_filter(array_merge(['city' => $bCity], $band['params'] ?? []))) }}" class="apna-budget-card apna-budget-compact">
                    <i class="fas {{ $band['icon'] ?? 'fa-wallet' }} apna-budget-glyph"></i>
                    <strong class="apna-budget-range">{{ $band['range'] ?? '' }}</strong>
                    <span class="apna-budget-arrow-box"><i class="fas fa-arrow-right"></i></span>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

@if($seekerSteps->isNotEmpty())
<section class="apna-section apna-section-light" style="padding-top: 8px;">
    <div class="market-wrap">
        <div class="apna-section-head">
            <div>
                <h2 class="apna-heading">{{ $hiwTitle }}</h2>
            </div>
        </div>
        <div class="apna-steps-grid">
            @foreach($seekerSteps as $idx => $step)
                <div class="apna-step-card apna-step-inline">
                    <span class="apna-step-num">{{ $step->badge ?: str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                    <span class="apna-step-slash">/</span>
                    <div>
                        <h3>{{ $step->title }}</h3>
                        <p>{{ $step->description }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

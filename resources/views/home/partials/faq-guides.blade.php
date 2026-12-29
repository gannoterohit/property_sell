@php
    $faqList = isset($faqs) && $faqs->count() > 0 ? $faqs->take(6) : collect();
    $faqTitle = trim((string) \App\Models\Setting::get('home_faq_title', 'Frequently asked questions'));
    $ctaTitle = trim((string) \App\Models\Setting::get('home_cta_title', ''));
    $ctaSubtitle = trim((string) \App\Models\Setting::get('home_cta_subtitle', ''));
    $ctaPrimaryText = trim((string) \App\Models\Setting::get('home_cta_primary_text', ''));
    $ctaSecondaryText = trim((string) \App\Models\Setting::get('home_cta_secondary_text', ''));
@endphp

@if($faqList->isNotEmpty())
<section class="apna-section apna-section-light">
    <div class="market-wrap">
        <div class="apna-section-head">
            <div>
                <h2 class="apna-heading">{{ $faqTitle !== '' ? $faqTitle : 'Frequently asked questions' }}</h2>
            </div>
        </div>
        <div class="apna-faq-grid-2">
            @foreach($faqList as $faq)
                @php
                    $q = is_array($faq) ? ($faq['question'] ?? '') : ($faq->question ?? '');
                    $a = is_array($faq) ? ($faq['answer'] ?? '') : ($faq->answer ?? '');
                @endphp
                @if($q && $a)
                <details class="apna-faq-item">
                    <summary>
                        <span>{{ $q }}</span>
                        <i class="fas fa-plus"></i>
                    </summary>
                    <div class="apna-faq-answer">{!! \App\Services\HtmlSanitizer::clean($a) !!}</div>
                </details>
                @endif
            @endforeach
        </div>
    </div>
</section>
@endif

@if($ctaTitle !== '' || $ctaSubtitle !== '')
<section class="apna-section apna-section-cta">
    <div class="market-wrap">
        <div class="apna-cta-box apna-cta-centered">
            @if($ctaTitle !== '')
                <h2>{{ $ctaTitle }}@if(!empty($displayCity)) in {{ $displayCity }}@endif?</h2>
            @endif
            @if($ctaSubtitle !== '')
                <p>{{ $ctaSubtitle }}</p>
            @endif
            <div class="apna-cta-actions">
                @if($ctaPrimaryText !== '')
                    <a href="{{ route('rooms.index', array_filter(['city' => $displayCity, 'purpose' => \App\Models\Setting::isRentEnabled() ? 'rent' : (\App\Models\Setting::isSellEnabled() ? 'sell' : null)])) }}" class="apna-cta-primary">
                        {{ $ctaPrimaryText }}
                    </a>
                @endif
                @if($ctaSecondaryText !== '')
                    <a href="{{ route('rooms.map') }}" class="apna-cta-secondary">
                        {{ $ctaSecondaryText }}
                    </a>
                @endif
            </div>
        </div>
    </div>
</section>
@endif

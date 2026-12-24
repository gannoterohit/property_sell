@php
    $faqList = isset($faqs) && $faqs->count() > 0 ? $faqs->take(6) : collect([
        ['question' => 'How do I schedule a property visit?', 'answer' => 'Open any listing, unlock or send a direct enquiry, and coordinate your preferred visit time directly with the host.'],
        ['question' => 'Are utilities included in the monthly rent?', 'answer' => 'Utility inclusion varies by property. Check the property description and amenities section or confirm during your visit.'],
        ['question' => 'Should I pay advance money before visiting?', 'answer' => 'Never pay any token money, visit charges, or deposit before physically inspecting the property.'],
        ['question' => 'How is property verification handled?', 'answer' => 'Listings go through manual review for accurate rent, location, photos, and availability before appearing live.'],
    ]);
    $siteNameLocal = \App\Models\Setting::get('website_name', 'ApnaNest');
@endphp

<section class="apna-section apna-section-light">
    <div class="market-wrap">
        <div class="apna-section-head">
            <div>
                <h2 class="apna-heading">Frequently asked questions</h2>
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
                    <p>{{ $a }}</p>
                </details>
                @endif
            @endforeach
        </div>
    </div>
</section>

<section class="apna-section apna-section-cta">
    <div class="market-wrap">
        <div class="apna-cta-box apna-cta-centered">
            <h2>Ready to find your next home @if(!empty($displayCity))in {{ $displayCity }}@endif?</h2>
            <p>Discover curated living spaces on {{ $siteNameLocal }} with honest details, real photos, and direct enquiries.</p>
            <div class="apna-cta-actions">
                <a href="{{ route('rooms.index', array_filter(['city' => $displayCity, 'purpose' => \App\Models\Setting::isRentEnabled() ? 'rent' : null])) }}" class="apna-cta-primary">
                    Explore Rentals
                </a>
                <a href="{{ route('rooms.map') }}" class="apna-cta-secondary">
                    Explore on Map
                </a>
            </div>
        </div>
    </div>
</section>

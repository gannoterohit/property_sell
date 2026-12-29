@extends('layouts.public')

@section('title', $seo['title'])
@if(!empty($seo['description']))@section('description', $seo['description'])@endif
@if(!empty($seo['canonical']))@section('canonical', $seo['canonical'])@endif
@if(!empty($seo['robots']))@section('robots', $seo['robots'])@endif

@section('content')
<section class="py-12 md:py-16" style="background: var(--bg-primary, #FAF9F6);">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-5xl">
        <!-- Header -->
        <div class="bg-white border p-6 md:p-10 mb-8" style="border-color: var(--border-subtle, #E6E2D8); border-top: 4px solid var(--accent-gold, #C8A45D);">
            <p class="text-xs font-bold uppercase tracking-widest mb-2" style="color: var(--accent-gold, #C8A45D);">Legal &amp; Privacy</p>
            <h1 class="text-3xl md:text-4xl font-black mb-3" style="color: var(--dark-primary, #14181F);">Cookie Policy</h1>
            <div class="flex flex-wrap items-center gap-4 text-xs" style="color: var(--text-secondary, #5A626E);">
                <span><strong>Last Updated:</strong> {{ \Carbon\Carbon::parse($config['policy_updated_at'])->format('F d, Y') }}</span>
                <span><strong>Policy Version:</strong> v{{ $config['policy_version'] }}</span>
                <button type="button" onclick="if(window.apnaCookieOpenModal){ window.apnaCookieOpenModal(); }"
                        class="px-3.5 py-1.5 font-bold cursor-pointer"
                        style="background: var(--dark-primary, #14181F); color: var(--text-on-dark, #FAF9F6); border: 1px solid var(--dark-primary, #14181F);">
                    Manage Cookie Settings
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Table of Contents -->
            <aside class="lg:col-span-1">
                <nav class="bg-white border p-5 sticky top-24" style="border-color: var(--border-subtle, #E6E2D8);" aria-label="Table of contents">
                    <h2 class="text-xs font-extrabold uppercase tracking-wider mb-3" style="color: var(--dark-primary, #14181F);">Contents</h2>
                    <ol class="space-y-2 text-xs" style="color: var(--text-secondary, #5A626E);">
                        <li><a href="#introduction" class="hover:underline">1. Introduction</a></li>
                        <li><a href="#what-are-cookies" class="hover:underline">2. What Are Cookies?</a></li>
                        <li><a href="#why-we-use" class="hover:underline">3. Why We Use Cookies</a></li>
                        <li><a href="#essential" class="hover:underline">4. Essential Cookies</a></li>
                        <li><a href="#functional" class="hover:underline">5. Functional Cookies</a></li>
                        <li><a href="#analytics" class="hover:underline">6. Analytics Cookies</a></li>
                        <li><a href="#marketing" class="hover:underline">7. Marketing Cookies</a></li>
                        <li><a href="#third-party" class="hover:underline">8. Third-Party Cookies</a></li>
                        <li><a href="#how-to-manage" class="hover:underline">9. How to Manage Cookies</a></li>
                        <li><a href="#withdraw-consent" class="hover:underline">10. How to Withdraw Consent</a></li>
                        <li><a href="#retention" class="hover:underline">11. Cookie Retention</a></li>
                        <li><a href="#policy-updates" class="hover:underline">12. Policy Updates</a></li>
                        <li><a href="#contact" class="hover:underline">13. Contact Information</a></li>
                    </ol>
                </nav>
            </aside>

            <!-- Policy Body -->
            <article class="lg:col-span-3 bg-white border p-6 md:p-10 space-y-8 text-sm leading-relaxed" style="border-color: var(--border-subtle, #E6E2D8); color: var(--text-primary, #14181F);">
                <section id="introduction">
                    <h2 class="text-xl font-extrabold mb-2">1. Introduction</h2>
                    <p>{{ $intro }}</p>
                </section>

                <section id="what-are-cookies">
                    <h2 class="text-xl font-extrabold mb-2">2. What Are Cookies?</h2>
                    <p>Cookies are small text files stored on your browser or device when you visit a website. Along with similar browser storage technologies (such as <code>localStorage</code>), cookies help websites stay secure, remember preferences, and understand how pages are used.</p>
                </section>

                <section id="why-we-use">
                    <h2 class="text-xl font-extrabold mb-2">3. Why We Use Cookies</h2>
                    <p>We use cookies to keep your session secure, protect forms against cross-site request forgery (CSRF), remember your preferred city and browsing history when permitted, and measure site performance or advertising effectiveness only with your explicit consent.</p>
                </section>

                @foreach($config['categories'] as $cat)
                    @php
                        $sectionIndex = match($cat->key) {
                            'essential' => 4,
                            'functional' => 5,
                            'analytics' => 6,
                            'marketing' => 7,
                            default => 7,
                        };
                    @endphp
                    <section id="{{ $cat->key }}">
                        <div class="flex flex-wrap items-center gap-2 mb-2">
                            <h2 class="text-xl font-extrabold">{{ $sectionIndex }}. {{ $cat->name }}</h2>
                            @if($cat->is_essential)
                                <span class="px-2 py-0.5 text-[10px] font-bold uppercase" style="background: var(--dark-primary, #14181F); color: var(--text-on-dark, #FAF9F6);">Always Active</span>
                            @else
                                <span class="px-2 py-0.5 text-[10px] font-bold uppercase" style="background: var(--bg-primary, #FAF9F6); border: 1px solid var(--border-subtle, #E6E2D8); color: var(--text-secondary, #5A626E);">Consent Required</span>
                            @endif
                        </div>
                        <p class="mb-3">{{ $cat->description }}</p>

                        @if($cat->activeCookies && $cat->activeCookies->count() > 0)
                            <div class="overflow-x-auto border" style="border-color: var(--border-subtle, #E6E2D8);">
                                <table class="w-full text-left border-collapse text-xs">
                                    <thead>
                                        <tr style="background: var(--bg-primary, #FAF9F6); border-bottom: 1px solid var(--border-subtle, #E6E2D8);">
                                            <th class="px-3 py-2 font-bold">Cookie Name</th>
                                            <th class="px-3 py-2 font-bold">Provider</th>
                                            <th class="px-3 py-2 font-bold">Purpose</th>
                                            <th class="px-3 py-2 font-bold">Duration</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($cat->activeCookies as $entry)
                                            <tr style="border-top: 1px solid var(--border-subtle, #E6E2D8);">
                                                <td class="px-3 py-2 font-mono font-bold">{{ $entry->name }}</td>
                                                <td class="px-3 py-2">{{ $entry->provider ?: $siteName }}</td>
                                                <td class="px-3 py-2">{{ $entry->purpose }}</td>
                                                <td class="px-3 py-2 whitespace-nowrap">{{ $entry->duration ?: 'Session' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </section>
                @endforeach

                <section id="third-party">
                    <h2 class="text-xl font-extrabold mb-2">8. Third-Party Cookies</h2>
                    <p>When optional Analytics or Marketing services are configured and you grant consent, third-party providers (such as Google Analytics, Google Ads, or Meta Pixel) may set their own cookies in accordance with their privacy policies. These scripts are blocked from loading before you give consent.</p>
                </section>

                <section id="how-to-manage">
                    <h2 class="text-xl font-extrabold mb-2">9. How to Manage Cookies</h2>
                    <p class="mb-3">You can choose which optional cookie categories to allow using our preference center at any time. You can also manage or delete cookies directly through your browser settings (Chrome, Firefox, Edge, Safari).</p>
                    <button type="button" onclick="if(window.apnaCookieOpenModal){ window.apnaCookieOpenModal(); }"
                            class="px-4 py-2 text-xs font-bold cursor-pointer"
                            style="background: var(--accent-gold, #C8A45D); color: var(--dark-primary, #14181F); border: 1px solid var(--accent-gold, #C8A45D);">
                        Open Cookie Settings
                    </button>
                </section>

                <section id="withdraw-consent">
                    <h2 class="text-xl font-extrabold mb-2">10. How to Withdraw Consent</h2>
                    <p>You may withdraw or change your consent at any time by clicking <strong>Cookie Settings</strong> in our website footer, toggling off optional categories, and saving your preferences. Closing the cookie banner using the close (<code>&times;</code>) button does not constitute consent.</p>
                </section>

                <section id="retention">
                    <h2 class="text-xl font-extrabold mb-2">11. Cookie Retention</h2>
                    <p>Your recorded cookie consent choice is stored for up to <strong>{{ $config['consent_days'] }} days</strong> unless you clear your browser storage, update your preferences earlier, or we publish an updated policy version.</p>
                </section>

                <section id="policy-updates">
                    <h2 class="text-xl font-extrabold mb-2">12. Policy Updates</h2>
                    <p>We may update this Cookie Policy from time to time to reflect changes in our platform or privacy practices. When we publish a new policy version, returning visitors will be invited to review and renew their preferences.</p>
                </section>

                @if($customHtml !== '')
                    <section class="pt-4 border-t" style="border-color: var(--border-subtle, #E6E2D8);">
                        {!! \App\Services\HtmlSanitizer::clean($customHtml) !!}
                    </section>
                @endif

                <section id="contact" class="pt-4 border-t" style="border-color: var(--border-subtle, #E6E2D8);">
                    <h2 class="text-xl font-extrabold mb-2">13. Contact Information</h2>
                    <p>If you have questions about how {{ $siteName }} uses cookies or handles privacy preferences, please contact us:</p>
                    <ul class="mt-2 space-y-1 text-sm">
                        @if($contactEmail)
                            <li><strong>Email:</strong> <a href="mailto:{{ $contactEmail }}" class="underline">{{ $contactEmail }}</a></li>
                        @endif
                        @if($contactPhone)
                            <li><strong>Phone:</strong> <a href="tel:{{ $contactPhone }}" class="underline">{{ $contactPhone }}</a></li>
                        @endif
                        <li><a href="{{ route('pages.contact') }}" class="underline font-bold">Visit our Contact Us page</a></li>
                    </ul>
                </section>
            </article>
        </div>
    </div>
</section>
@endsection

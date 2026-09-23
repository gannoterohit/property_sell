@php
    $appPlayStore = \App\Models\Setting::get('play_store_url', '#');
    $appAppStore = \App\Models\Setting::get('app_store_url', '#');
    $websiteName = \App\Models\Setting::get('website_name', 'ApnaNest');
@endphp
<section class="market-section py-8">
    <div class="market-wrap">
        <div class="bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 text-white rounded-3xl p-6 lg:p-8 border border-indigo-500/20 shadow-2xl relative overflow-hidden">
            <div class="flex flex-col lg:flex-row items-center justify-between gap-6 relative z-10">
                
                <!-- Left: App Icon & Heading -->
                <div class="flex items-center gap-5 w-full lg:w-auto">
                    <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl bg-indigo-600/30 border border-indigo-400/30 backdrop-blur flex-shrink-0 flex flex-col items-center justify-center text-center p-2">
                        <i class="fas fa-mobile-screen-button text-3xl sm:text-4xl text-emerald-400"></i>
                        <span class="text-[9px] font-black text-emerald-300 uppercase tracking-widest mt-1">APP AVAILABLE</span>
                    </div>
                    <div>
                        <span class="inline-block px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 text-[10px] font-extrabold uppercase tracking-wider mb-1">
                            <i class="fas fa-bolt text-amber-400"></i> Fast &amp; Easy
                        </span>
                        <h2 class="text-xl sm:text-2xl font-black text-white leading-tight">Find Properties on the Go!</h2>
                        <p class="text-xs text-slate-300 mt-1 max-w-md leading-relaxed">Download {{ $websiteName }} app for instant alerts, direct owner calling &amp; easy search.</p>
                    </div>
                </div>

                <!-- Right: QR Code & Download Links -->
                <div class="flex flex-wrap items-center gap-4 w-full lg:w-auto justify-start lg:justify-end border-t lg:border-t-0 border-white/10 pt-4 lg:pt-0">
                    <div class="bg-white p-2.5 rounded-xl shadow-lg border border-slate-200 text-center flex-shrink-0">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data={{ urlencode(url()->current()) }}" alt="Scan QR Code" class="w-20 h-20 rounded-md">
                        <span class="text-[9px] font-black text-slate-800 block mt-1 uppercase tracking-wider">Scan QR</span>
                    </div>
                    <div class="flex flex-col gap-2">
                        @if($appPlayStore && $appPlayStore !== '#')
                            <a href="{{ $appPlayStore }}" target="_blank" class="px-4 py-2 bg-white/10 hover:bg-white/20 border border-white/20 rounded-xl text-xs font-bold text-white transition flex items-center gap-2">
                                <i class="fab fa-google-play text-emerald-400 text-sm"></i> Google Play
                            </a>
                        @endif
                        @if($appAppStore && $appAppStore !== '#')
                            <a href="{{ $appAppStore }}" target="_blank" class="px-4 py-2 bg-white/10 hover:bg-white/20 border border-white/20 rounded-xl text-xs font-bold text-white transition flex items-center gap-2">
                                <i class="fab fa-apple text-white text-sm"></i> App Store
                            </a>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

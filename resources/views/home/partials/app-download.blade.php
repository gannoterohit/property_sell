@php
    $appPlayStore = \App\Models\Setting::get('play_store_url', '#');
    $appAppStore = \App\Models\Setting::get('app_store_url', '#');
    $websiteName = \App\Models\Setting::get('website_name', 'ApnaNest');
@endphp
<section class="market-section py-8">
    <div class="market-wrap">
        <div class="bg-gradient-to-r from-indigo-50 via-blue-50 to-indigo-100/70 text-slate-900 rounded-3xl p-6 lg:p-8 border border-indigo-200/80 shadow-lg relative overflow-hidden">
            <div class="flex flex-col lg:flex-row items-center justify-between gap-6 relative z-10">
                
                <!-- Left: App Icon & Heading -->
                <div class="flex items-center gap-5 w-full lg:w-auto">
                    <div class="w-18 h-18 sm:w-22 sm:h-22 rounded-2xl bg-white border border-indigo-100 shadow-md flex-shrink-0 flex flex-col items-center justify-center text-center p-3">
                        <i class="fas fa-mobile-screen-button text-3xl sm:text-4xl text-indigo-600"></i>
                        <span class="text-[9px] font-black text-indigo-800 uppercase tracking-widest mt-1">APP ACTIVE</span>
                    </div>
                    <div>
                        <span class="inline-flex items-center gap-1 px-3 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-extrabold uppercase tracking-wider mb-1.5 border border-emerald-200">
                            <i class="fas fa-bolt text-amber-500"></i> Fast &amp; Easy Search
                        </span>
                        <h2 class="text-xl sm:text-2xl font-black text-slate-900 leading-tight">Find Properties on the Go!</h2>
                        <p class="text-sm text-slate-600 mt-1 max-w-md leading-relaxed font-medium">Download {{ $websiteName }} app for instant alerts, direct owner calling &amp; easy search.</p>
                    </div>
                </div>

                <!-- Right: QR Code & Download Links -->
                <div class="flex flex-wrap items-center gap-4 w-full lg:w-auto justify-start lg:justify-end border-t lg:border-t-0 border-indigo-200/60 pt-4 lg:pt-0">
                    <div class="bg-white p-2.5 rounded-2xl shadow-md border border-slate-200 text-center flex-shrink-0">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data={{ urlencode(url()->current()) }}" alt="Scan QR Code" class="w-20 h-20 rounded-lg">
                        <span class="text-[9px] font-black text-slate-800 block mt-1 uppercase tracking-wider">Scan to Download</span>
                    </div>
                    <div class="flex flex-col gap-2.5">
                        @if($appPlayStore && $appPlayStore !== '#')
                            <a href="{{ $appPlayStore }}" target="_blank" class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-xs font-black transition flex items-center gap-2.5 shadow-md">
                                <i class="fab fa-google-play text-emerald-400 text-base"></i> Google Play
                            </a>
                        @endif
                        @if($appAppStore && $appAppStore !== '#')
                            <a href="{{ $appAppStore }}" target="_blank" class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-xs font-black transition flex items-center gap-2.5 shadow-md">
                                <i class="fab fa-apple text-white text-base"></i> App Store
                            </a>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>


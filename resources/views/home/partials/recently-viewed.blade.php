<section id="recently-viewed-homepage-section" class="market-section soft hidden">
    <div class="market-wrap">
        <div class="market-section-head flex items-center justify-between">
            <div>
                <span class="market-kicker text-indigo-600 font-bold uppercase tracking-wider text-[11px]">
                    <i class="fas fa-clock-rotate-left mr-1"></i> Pick Up Where You Left Off
                </span>
                <h2 class="text-xl sm:text-2xl font-black text-slate-900 mt-1">Recently Viewed Properties</h2>
                <p class="text-slate-500 text-xs sm:text-sm">Quickly revisit flats and rooms you browsed earlier.</p>
            </div>
            <button type="button"
                    onclick="clearRecentlyViewedHome()"
                    class="text-xs font-bold text-slate-400 hover:text-rose-600 transition flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200/80 bg-white hover:border-rose-200">
                <i class="fas fa-trash-can text-[11px]"></i>
                <span>Clear History</span>
            </button>
        </div>

        <div id="recently-viewed-homepage-grid" class="market-room-grid mt-6">
            {{-- Dynamically populated via JavaScript --}}
        </div>
    </div>
</section>

<script>
function renderRecentlyViewedHome() {
    try {
        const sec = document.getElementById('recently-viewed-homepage-section');
        const grid = document.getElementById('recently-viewed-homepage-grid');
        if (!sec || !grid) return;

        const raw = localStorage.getItem('recently_viewed_rooms');
        if (!raw) {
            sec.classList.add('hidden');
            return;
        }

        const items = JSON.parse(raw);
        if (!Array.isArray(items) || items.length === 0) {
            sec.classList.add('hidden');
            return;
        }

        let html = '';
        items.slice(0, 4).forEach(item => {
            const priceHtml = item.is_for_sell
                ? `<span class="text-emerald-700 font-black text-base">₹${item.price}</span>`
                : `<span class="text-emerald-700 font-black text-base">₹${Number(item.rent || 0).toLocaleString('en-IN')}</span><span class="text-slate-400 text-xs font-medium">/mo</span>`;

            const badgeBg = item.is_for_sell ? 'bg-violet-600' : 'bg-emerald-600';
            const badgeText = item.is_for_sell ? 'For Sale' : 'For Rent';

            html += `
                <div class="market-room-card group bg-white rounded-2xl border border-slate-200/90 hover:border-slate-300 shadow-xs hover:shadow-xl transition-all duration-300 overflow-hidden flex flex-col h-full hover:-translate-y-1">
                    <a href="${item.url}" class="room-image relative block overflow-hidden bg-slate-100 aspect-[16/10]">
                        <img src="${item.photo || '/assets/images/default-room.svg'}"
                             alt="${item.title}"
                             width="400" height="260"
                             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                             loading="lazy"
                             onerror="this.onerror=null;this.src='/assets/images/default-room.svg'">

                        <div class="absolute top-3 left-3 flex items-center gap-1.5 z-10">
                            <span class="inline-flex items-center gap-1 ${badgeBg} text-white text-[10px] font-black uppercase tracking-wider px-2.5 py-1 rounded-lg shadow-sm">
                                ${badgeText}
                            </span>
                        </div>
                    </a>

                    <div class="p-4 flex flex-col flex-1 justify-between">
                        <div>
                            <div class="flex items-center justify-between text-[11px] text-slate-500 mb-1">
                                <span class="font-bold text-indigo-600 uppercase tracking-wider">${item.property_type || 'Property'}</span>
                                <span><i class="fas fa-location-dot text-slate-400 mr-1"></i>${item.city || ''}</span>
                            </div>
                            <h3 class="font-bold text-slate-900 text-sm leading-snug line-clamp-1 group-hover:text-indigo-600 transition">
                                <a href="${item.url}">${item.title}</a>
                            </h3>
                        </div>

                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between">
                            <div>${priceHtml}</div>
                            <a href="${item.url}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-600 text-indigo-600 hover:text-white text-xs font-bold transition">
                                <span>View</span>
                                <i class="fas fa-arrow-right text-[10px]"></i>
                            </a>
                        </div>
                    </div>
                </div>
            `;
        });

        grid.innerHTML = html;
        sec.classList.remove('hidden');
    } catch (e) {
        console.warn('Recently viewed error:', e);
    }
}

function clearRecentlyViewedHome() {
    localStorage.removeItem('recently_viewed_rooms');
    const sec = document.getElementById('recently-viewed-homepage-section');
    if (sec) sec.classList.add('hidden');
}

document.addEventListener('DOMContentLoaded', renderRecentlyViewedHome);
</script>

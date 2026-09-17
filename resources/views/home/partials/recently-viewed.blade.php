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
const DEFAULT_ROOM_SVG = "data:image/svg+xml;charset=UTF-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='400' height='260' viewBox='0 0 400 260' fill='%23f1f5f9'%3E%3Crect width='400' height='260' fill='%23f1f5f9'/%3E%3Cg transform='translate(130, 50)'%3E%3Cpolygon points='70,10 10,65 130,65' fill='%23cbd5e1'/%3E%3Crect x='25' y='65' width='90' height='65' fill='%23e2e8f0'/%3E%3Crect x='55' y='85' width='30' height='45' fill='%2394a3b8' rx='2'/%3E%3Crect x='32' y='74' width='16' height='16' rx='3' fill='%2394a3b8'/%3E%3Crect x='92' y='74' width='16' height='16' rx='3' fill='%2394a3b8'/%3E%3C/g%3E%3Ctext x='200' y='210' font-family='sans-serif' font-size='14' font-weight='700' fill='%2364748b' text-anchor='middle'%3EApnaNest Property%3C/text%3E%3C/svg%3E";

function resolveRoomImage(img) {
    if (!img || img === 'undefined' || img.includes('undefined') || img.includes('placehold.co')) {
        return DEFAULT_ROOM_SVG;
    }
    if (img.startsWith('http://') || img.startsWith('https://') || img.startsWith('data:')) {
        return img;
    }
    const clean = img.replace(/^\/+/, '');
    return '{{ url("/") }}/' + clean;
}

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

        const sellEnabled = {{ \App\Models\Setting::isSellEnabled() ? 'true' : 'false' }};
        const rentEnabled = {{ \App\Models\Setting::isRentEnabled() ? 'true' : 'false' }};

        const filteredItems = items.filter(item => {
            const isSell = Boolean(item.is_for_sell || item.is_sell);
            if (isSell && !sellEnabled) return false;
            if (!isSell && !rentEnabled) return false;
            return true;
        });

        if (filteredItems.length === 0) {
            sec.classList.add('hidden');
            return;
        }

        let html = '';
        filteredItems.slice(0, 4).forEach(item => {
            const isSell = Boolean(item.is_for_sell || item.is_sell);
            const priceHtml = isSell
                ? `<span class="text-emerald-700 font-black text-base">${item.display_price || ('₹' + Number(item.price || item.rent || 0).toLocaleString('en-IN'))}</span>`
                : `<span class="text-emerald-700 font-black text-base">${item.display_price || ('₹' + Number(item.rent || 0).toLocaleString('en-IN'))}</span><span class="text-slate-400 text-xs font-medium">/mo</span>`;

            const badgeBg = isSell ? 'bg-violet-600' : 'bg-emerald-600';
            const badgeText = isSell ? 'For Sale' : 'For Rent';
            const rawImg = item.image || item.photo || item.thumb || '';
            const imgSrc = resolveRoomImage(rawImg);
            const propType = item.property_type || item.room_type || 'Property';
            const roomUrl = item.url || ('{{ url("/rooms") }}/' + (item.slug || item.id));

            html += `
                <div class="market-room-card group bg-white rounded-2xl border border-slate-200/90 hover:border-slate-300 shadow-xs hover:shadow-xl transition-all duration-300 overflow-hidden flex flex-col h-full hover:-translate-y-1">
                    <a href="${roomUrl}" class="room-image relative block overflow-hidden bg-slate-100 aspect-[16/10]">
                        <img src="${imgSrc}"
                             alt="${item.title || 'Property'}"
                             width="400" height="260"
                             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                             loading="lazy"
                             onerror="this.onerror=null;this.src=DEFAULT_ROOM_SVG;">

                        <div class="absolute top-3 left-3 flex items-center gap-1.5 z-10">
                            <span class="inline-flex items-center gap-1 ${badgeBg} text-white text-[10px] font-black uppercase tracking-wider px-2.5 py-1 rounded-lg shadow-sm">
                                ${badgeText}
                            </span>
                        </div>
                    </a>

                    <div class="p-4 flex flex-col flex-1 justify-between">
                        <div>
                            <div class="flex items-center justify-between text-[11px] text-slate-500 mb-1">
                                <span class="font-bold text-indigo-600 uppercase tracking-wider">${propType}</span>
                                <span><i class="fas fa-location-dot text-slate-400 mr-1"></i>${item.city || ''}</span>
                            </div>
                            <h3 class="font-bold text-slate-900 text-sm leading-snug line-clamp-1 group-hover:text-indigo-600 transition">
                                <a href="${roomUrl}">${item.title || 'Untitled Property'}</a>
                            </h3>
                        </div>

                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between">
                            <div>${priceHtml}</div>
                            <a href="${roomUrl}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-600 text-indigo-600 hover:text-white text-xs font-bold transition">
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

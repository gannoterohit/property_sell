{{-- =========================================================================
     LISTING QUALITY & HEALTH SCORE METER
     Real-time dynamic checklist & completeness tracker for Owner / Broker
     ========================================================================= --}}
<div id="listingHealthCard" class="bg-white rounded-2xl shadow-xs border border-slate-200 p-4 mb-4 transition-all">
    <div class="flex items-center justify-between gap-3 mb-2">
        <div class="flex items-center gap-2">
            <div id="healthIconBox" class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-sm font-black transition-colors">
                <i class="fas fa-gauge-high"></i>
            </div>
            <div>
                <span class="text-xs font-black text-slate-800 flex items-center gap-1.5">
                    Listing Quality Score
                    <span id="healthScoreBadge" class="px-2 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider bg-amber-100 text-amber-800 transition-colors">
                        Fair (40%)
                    </span>
                </span>
                <p id="healthTipText" class="text-[11px] text-slate-500 font-medium transition-all">
                    Fill in complete property details to get 4x more direct calls & inquiries.
                </p>
            </div>
        </div>
        <div class="text-right shrink-0">
            <span id="healthPercentText" class="text-xl font-black text-slate-900 tracking-tight transition-colors">40%</span>
        </div>
    </div>

    {{-- Progress Bar --}}
    <div class="h-2 w-full bg-slate-100 rounded-full overflow-hidden p-0.5 border border-slate-100 mb-3">
        <div id="healthProgressBar" class="h-full rounded-full bg-amber-500 transition-all duration-500" style="width: 40%;"></div>
    </div>

    {{-- Live Feature Checklist Pills --}}
    <div class="flex flex-wrap gap-1.5 text-[10px] font-bold">
        <span id="check-basic" class="px-2.5 py-1 rounded-lg border border-slate-200 text-slate-400 bg-slate-50 transition-colors flex items-center gap-1">
            <i class="fas fa-circle-check"></i> Basic Info
        </span>
        <span id="check-location" class="px-2.5 py-1 rounded-lg border border-slate-200 text-slate-400 bg-slate-50 transition-colors flex items-center gap-1">
            <i class="fas fa-circle-check"></i> Location & Area
        </span>
        <span id="check-pricing" class="px-2.5 py-1 rounded-lg border border-slate-200 text-slate-400 bg-slate-50 transition-colors flex items-center gap-1">
            <i class="fas fa-circle-check"></i> Pricing
        </span>
        <span id="check-photos" class="px-2.5 py-1 rounded-lg border border-slate-200 text-slate-400 bg-slate-50 transition-colors flex items-center gap-1">
            <i class="fas fa-circle-check"></i> Photos (3+)
        </span>
        <span id="check-amenities" class="px-2.5 py-1 rounded-lg border border-slate-200 text-slate-400 bg-slate-50 transition-colors flex items-center gap-1">
            <i class="fas fa-circle-check"></i> Amenities
        </span>
    </div>
</div>

<script>
(function() {
    function calculateListingHealth() {
        const form = document.getElementById('multiStepForm');
        if (!form) return;

        let score = 0;

        // 1. Basic Info (Category & Title & Description)
        const purpose = form.querySelector('input[name="purpose"]:checked')?.value;
        const category = form.querySelector('[name="property_category_id"]')?.value;
        const title = form.querySelector('input[name="title"]')?.value?.trim() || '';
        const desc = form.querySelector('textarea[name="description"]')?.value?.trim() || '';

        let hasBasic = false;
        if (purpose && category) score += 10;
        if (title.length >= 15) score += 10;
        if (desc.length >= 30) score += 10;
        if (purpose && category && title.length >= 15) hasBasic = true;

        // 2. Location (City, Address, Landmark)
        const city = form.querySelector('input[name="city"]')?.value?.trim() || '';
        const address = form.querySelector('textarea[name="address"], input[name="address"]')?.value?.trim() || '';
        const landmarks = form.querySelectorAll('input[name="landmarks[]"]');
        let hasLandmark = false;
        landmarks.forEach(l => { if (l.value.trim().length > 0) hasLandmark = true; });

        let hasLocation = false;
        if (city && address.length >= 5) {
            score += 15;
            if (hasLandmark) score += 5;
            hasLocation = true;
        }

        // 3. Pricing
        const rent = parseFloat(form.querySelector('input[name="rent"]')?.value || '0');
        const price = parseFloat(form.querySelector('input[name="price"]')?.value || '0');
        let hasPricing = false;
        if ((purpose === 'rent' && rent > 0) || (purpose === 'sell' && price > 0)) {
            score += 15;
            hasPricing = true;
        }

        // 4. Photos (At least 1 = 10, >= 3 = +15)
        const photosInput = form.querySelector('input[name="photos[]"]');
        const existingPhotos = form.querySelectorAll('.existing-photo-thumb, .preview-thumb');
        const photoCount = (photosInput?.files?.length || 0) + existingPhotos.length;

        let hasPhotos = false;
        if (photoCount >= 3) {
            score += 25;
            hasPhotos = true;
        } else if (photoCount >= 1) {
            score += 12;
        }

        // 5. Amenities (at least 2 selected)
        const checkedAmenities = form.querySelectorAll('input[name="amenities[]"]:checked');
        let hasAmenities = false;
        if (checkedAmenities.length >= 2) {
            score += 10;
            hasAmenities = true;
        }

        score = Math.min(100, Math.max(10, score));

        // Update UI Elements
        const progressBar = document.getElementById('healthProgressBar');
        const percentText = document.getElementById('healthPercentText');
        const badge = document.getElementById('healthScoreBadge');
        const iconBox = document.getElementById('healthIconBox');
        const tipText = document.getElementById('healthTipText');

        if (progressBar) progressBar.style.width = score + '%';
        if (percentText) percentText.textContent = score + '%';

        // Checkmark pill updates
        const updatePill = (id, active) => {
            const el = document.getElementById(id);
            if (!el) return;
            if (active) {
                el.className = 'px-2.5 py-1 rounded-lg border border-emerald-300 text-emerald-700 bg-emerald-50 transition-colors flex items-center gap-1 font-bold';
            } else {
                el.className = 'px-2.5 py-1 rounded-lg border border-slate-200 text-slate-400 bg-slate-50 transition-colors flex items-center gap-1 font-medium';
            }
        };

        updatePill('check-basic', hasBasic);
        updatePill('check-location', hasLocation);
        updatePill('check-pricing', hasPricing);
        updatePill('check-photos', hasPhotos);
        updatePill('check-amenities', hasAmenities);

        // Styling based on score tier
        if (score >= 80) {
            if (progressBar) progressBar.className = 'h-full rounded-full bg-emerald-500 transition-all duration-500';
            if (badge) {
                badge.textContent = 'Excellent ⭐';
                badge.className = 'px-2 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider bg-emerald-100 text-emerald-800 transition-colors';
            }
            if (iconBox) iconBox.className = 'w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm font-black transition-colors';
            if (tipText) tipText.textContent = '🎉 Outstanding listing! High quality listings receive 4x more inquiries and top search ranking.';
        } else if (score >= 50) {
            if (progressBar) progressBar.className = 'h-full rounded-full bg-indigo-500 transition-all duration-500';
            if (badge) {
                badge.textContent = 'Good (' + score + '%)';
                badge.className = 'px-2 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider bg-indigo-100 text-indigo-800 transition-colors';
            }
            if (iconBox) iconBox.className = 'w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm font-black transition-colors';
            if (tipText) {
                if (!hasPhotos) {
                    tipText.textContent = 'Tip: Upload at least 3 clear property photos to boost your quality score to Excellent.';
                } else if (!hasLocation) {
                    tipText.textContent = 'Tip: Add complete address and nearby landmark so seekers can find your property easily.';
                } else {
                    tipText.textContent = 'Good progress! Add more amenities and description to reach 100% score.';
                }
            }
        } else {
            if (progressBar) progressBar.className = 'h-full rounded-full bg-amber-500 transition-all duration-500';
            if (badge) {
                badge.textContent = 'Needs Info (' + score + '%)';
                badge.className = 'px-2 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider bg-amber-100 text-amber-800 transition-colors';
            }
            if (iconBox) iconBox.className = 'w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-sm font-black transition-colors';
            if (tipText) tipText.textContent = 'Fill in basic property details, price, and at least 3 photos to get verified and attract genuine inquiries.';
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('multiStepForm');
        if (form) {
            form.addEventListener('input', calculateListingHealth);
            form.addEventListener('change', calculateListingHealth);
            setTimeout(calculateListingHealth, 300);
        }
    });

    window.calculateListingHealth = calculateListingHealth;
})();
</script>

{{-- Payment Selection Modal --}}
<div id="paymentSelectionModal" class="hidden fixed inset-0 bg-black bg-opacity-60 z-50 flex items-center justify-center p-4 backdrop-blur-sm">
    <div class="bg-white rounded-[2rem] p-6 max-w-sm w-full shadow-2xl transform transition-all scale-100">
        <div class="text-center mb-6">
            <div class="w-16 h-16 bg-indigo-50 rounded-full flex items-center justify-center mx-auto mb-4 text-indigo-600"><i class="fas fa-coins text-2xl"></i></div>
            <h3 class="text-xl font-black text-gray-900">Select Payment Method</h3>
            <p class="text-gray-500 text-sm mt-1">Amount to Pay: <span id="payAmount" class="font-bold text-gray-900">₹0</span></p>
        </div>
        <div class="space-y-3">
            @if(\App\Models\Setting::isEnabled('wallet_enabled', true))
            <button onclick="confirmPaymentSelection('wallet')" class="w-full group relative flex items-center p-4 border-2 border-gray-100 rounded-xl hover:border-indigo-500 hover:bg-indigo-50 transition-all">
                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center text-green-600 mr-3 text-lg group-hover:scale-110 transition-transform"><i class="fas fa-wallet"></i></div>
                <div class="text-left"><p class="font-bold text-gray-900 group-hover:text-indigo-700">Wallet Balance</p><p class="text-xs text-gray-500">Available: ₹{{ number_format(auth()->user()->wallet_balance ?? 0, 2) }}</p></div>
                <i class="fas fa-arrow-right ml-auto text-indigo-400 opacity-0 group-hover:opacity-100 transition-opacity"></i>
            </button>
            @endif
            <button onclick="confirmPaymentSelection('online')" class="w-full group relative flex items-center p-4 border-2 border-gray-100 rounded-xl hover:border-indigo-500 hover:bg-indigo-50 transition-all">
                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 mr-3 text-lg group-hover:scale-110 transition-transform"><i class="fas fa-credit-card"></i></div>
                <div class="text-left"><p class="font-bold text-gray-900 group-hover:text-indigo-700">Pay Online</p><p class="text-xs text-gray-500">UPI, Cards, Netbanking</p></div>
                <i class="fas fa-arrow-right ml-auto text-indigo-400 opacity-0 group-hover:opacity-100 transition-opacity"></i>
            </button>
        </div>
        <button onclick="closePaymentSelectionModal()" class="mt-6 w-full text-gray-400 font-bold text-sm hover:text-gray-600 transition">Cancel</button>
    </div>
</div>

{{-- Image Lightbox Modal --}}
<div id="lightboxModal" class="hidden fixed inset-0 bg-black/95 z-[100] flex items-center justify-center p-4 backdrop-blur-sm cursor-zoom-out" onclick="closeLightbox()">
    <button class="absolute top-6 right-6 text-white text-3xl hover:text-gray-300 transition-colors" onclick="closeLightbox()"><i class="fas fa-times"></i></button>
    <div class="relative max-w-5xl w-full h-full flex items-center justify-center" onclick="event.stopPropagation()">
        <img id="lightboxImage" src="" class="max-w-full max-h-full object-contain rounded-lg shadow-2xl transition-all duration-300 transform scale-95" alt="Room Photo">
        <button class="absolute left-4 top-1/2 -translate-y-1/2 w-12 h-12 bg-white/10 hover:bg-white/20 text-white rounded-full flex items-center justify-center transition-colors" onclick="navigateLightbox(-1)"><i class="fas fa-chevron-left text-xl"></i></button>
        <button class="absolute right-4 top-1/2 -translate-y-1/2 w-12 h-12 bg-white/10 hover:bg-white/20 text-white rounded-full flex items-center justify-center transition-colors" onclick="navigateLightbox(1)"><i class="fas fa-chevron-right text-xl"></i></button>
    </div>
</div>

{{-- Payment Modal --}}
<div id="paymentModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center backdrop-blur-sm">
    <div class="bg-white rounded-2xl p-6 max-w-md w-full mx-4 shadow-2xl">
        <h3 class="text-xl font-black mb-4 flex items-center gap-2"><i class="fas fa-shield-alt text-indigo-600"></i>Complete Payment</h3>
        <div id="razorpay-container" class="mb-4 min-h-[100px] flex items-center justify-center bg-slate-50 rounded-xl border-2 border-dashed border-slate-200"><p class="text-slate-400 text-sm italic">Loading secure payment gateway...</p></div>
        <button onclick="closePaymentModal()" class="w-full bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold py-3 rounded-xl transition-colors">Cancel Transaction</button>
    </div>
</div>

{{-- Property Enquiry & Site Visit Modal --}}
<div id="leadEnquiryModal" class="hidden fixed inset-0 bg-black/60 z-[90] flex items-center justify-center p-4 backdrop-blur-sm">
    <div class="bg-white rounded-3xl p-6 max-w-md w-full shadow-2xl transform transition-all overflow-hidden border border-slate-100">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div class="flex items-center gap-2">
                <span class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm font-bold">
                    <i class="fa-solid fa-paper-plane"></i>
                </span>
                <div>
                    <h3 id="leadModalTitle" class="text-base font-extrabold text-slate-900">Contact Host</h3>
                    <p class="text-[11px] text-slate-500">Direct response from property host</p>
                </div>
            </div>
            <button onclick="closeLeadModal()" class="w-8 h-8 rounded-full bg-slate-100 text-slate-500 hover:bg-slate-200 flex items-center justify-center transition">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <form id="leadEnquiryForm" onsubmit="submitLeadEnquiry(event)" class="mt-4 space-y-3.5">
            @csrf
            @guest
                <div class="grid grid-cols-2 gap-2.5">
                    <div class="col-span-2">
                        <label for="leadGuestName" class="block text-xs font-bold text-slate-700 mb-1">Your Name</label>
                        <input id="leadGuestName" name="name" type="text" required maxlength="100" autocomplete="name" class="w-full h-10 rounded-xl border border-slate-200 bg-slate-50 px-3 text-xs font-semibold text-slate-800 focus:border-indigo-500 focus:bg-white focus:outline-none">
                    </div>
                    <div>
                        <label for="leadGuestPhone" class="block text-xs font-bold text-slate-700 mb-1">Mobile Number</label>
                        <input id="leadGuestPhone" name="phone" type="tel" required inputmode="numeric" pattern="[6-9][0-9]{9}" maxlength="10" autocomplete="tel-national" placeholder="10-digit number" class="w-full h-10 rounded-xl border border-slate-200 bg-slate-50 px-3 text-xs font-semibold text-slate-800 focus:border-indigo-500 focus:bg-white focus:outline-none">
                    </div>
                    <div>
                        <label for="leadGuestEmail" class="block text-xs font-bold text-slate-700 mb-1">Email (Optional)</label>
                        <input id="leadGuestEmail" name="email" type="email" maxlength="150" autocomplete="email" class="w-full h-10 rounded-xl border border-slate-200 bg-slate-50 px-3 text-xs font-semibold text-slate-800 focus:border-indigo-500 focus:bg-white focus:outline-none">
                    </div>
                </div>
            @endguest
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Enquiry Purpose</label>
                <select id="leadEnquiryType" name="enquiry_type" onchange="toggleLeadFields()" class="w-full h-10 rounded-xl border border-slate-200 bg-slate-50 px-3 text-xs font-bold text-slate-800 focus:border-indigo-500 focus:bg-white focus:outline-none">
                    <option value="site_visit">📅 Schedule In-Person Site Visit</option>
                    @if(isset($room) && $room->isForSell())
                        <option value="offer_price">🏷️ Submit Price Offer</option>
                        <option value="loan_assistance">🏦 Bank Home Loan Assistance</option>
                    @endif
                    <option value="general">💬 General Question / Availability</option>
                </select>
            </div>

            {{-- Site Visit Date & Slot --}}
            <div id="leadVisitFields" class="grid grid-cols-2 gap-2.5">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Preferred Date</label>
                    <input type="date" name="preferred_date" min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d', strtotime('+1 day')) }}" class="w-full h-10 rounded-xl border border-slate-200 bg-slate-50 px-3 text-xs font-semibold text-slate-800 focus:border-indigo-500 focus:bg-white focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Time Slot</label>
                    <select name="preferred_time_slot" class="w-full h-10 rounded-xl border border-slate-200 bg-slate-50 px-2 text-xs font-semibold text-slate-800 focus:border-indigo-500 focus:bg-white focus:outline-none">
                        <option value="Morning (10 AM - 1 PM)">Morning (10 - 1 PM)</option>
                        <option value="Afternoon (1 PM - 4 PM)">Afternoon (1 - 4 PM)</option>
                        <option value="Evening (4 PM - 7 PM)">Evening (4 - 7 PM)</option>
                    </select>
                </div>
            </div>

            {{-- Price Offer Field --}}
            <div id="leadOfferField" class="hidden">
                <label class="block text-xs font-bold text-slate-700 mb-1">Your Offer Price (₹)</label>
                <input type="number" name="offer_amount" placeholder="e.g. 4500000" class="w-full h-10 rounded-xl border border-slate-200 bg-slate-50 px-3 text-xs font-semibold text-slate-800 focus:border-indigo-500 focus:bg-white focus:outline-none">
            </div>

            @if(isset($room) && $room->isForSell())
                <div class="flex items-center gap-2 p-2.5 rounded-xl bg-purple-50/70 border border-purple-200/70">
                    <input type="checkbox" id="needHomeLoan" name="need_home_loan" value="1" class="rounded text-purple-600 focus:ring-purple-500">
                    <label for="needHomeLoan" class="text-xs font-bold text-purple-900 cursor-pointer">
                        I am interested in Bank Home Loan guidance
                    </label>
                </div>
            @endif

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Message (Optional)</label>
                <textarea name="message" rows="2" placeholder="Tell host your requirements, moving date, or question..." class="w-full rounded-xl border border-slate-200 bg-slate-50 p-2.5 text-xs text-slate-800 focus:border-indigo-500 focus:bg-white focus:outline-none"></textarea>
            </div>

            <button type="submit" id="btnSubmitLead" class="w-full h-11 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-black text-xs uppercase tracking-wider flex items-center justify-center gap-2 shadow-md transition">
                <i class="fa-solid fa-paper-plane text-xs"></i>
                <span>Submit Request</span>
            </button>
        </form>
    </div>
</div>

<script>
function openLeadModal(type = 'general') {
    const modal = document.getElementById('leadEnquiryModal');
    const typeSelect = document.getElementById('leadEnquiryType');
    if (modal) {
        if (type === 'offer') type = 'offer_price';
        if (typeSelect && type) {
            typeSelect.value = type;
        }
        toggleLeadFields();
        modal.classList.remove('hidden');
    }
}

function closeLeadModal() {
    const modal = document.getElementById('leadEnquiryModal');
    if (modal) modal.classList.add('hidden');
}

function toggleLeadFields() {
    const type = document.getElementById('leadEnquiryType')?.value;
    const visitFields = document.getElementById('leadVisitFields');
    const offerField = document.getElementById('leadOfferField');
    const title = document.getElementById('leadModalTitle');

    if (type === 'site_visit') {
        if (visitFields) visitFields.classList.remove('hidden');
        if (offerField) offerField.classList.add('hidden');
        if (title) title.innerText = 'Schedule Site Visit';
    } else if (type === 'offer_price') {
        if (visitFields) visitFields.classList.add('hidden');
        if (offerField) offerField.classList.remove('hidden');
        if (title) title.innerText = 'Submit Price Offer';
    } else {
        if (visitFields) visitFields.classList.add('hidden');
        if (offerField) offerField.classList.add('hidden');
        if (title) title.innerText = 'Send Enquiry to Host';
    }
}

async function submitLeadEnquiry(e) {
    e.preventDefault();
    const form = document.getElementById('leadEnquiryForm');
    const btn = document.getElementById('btnSubmitLead');
    if (!form || !btn) return;

    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Submitting...';

    const formData = new FormData(form);
    const payload = Object.fromEntries(formData.entries());

    try {
        const response = await fetch("{{ isset($room) ? route('rooms.enquire', $room->id) : '#' }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify(payload)
        });

        const data = await response.json();
        if (response.ok && data.success) {
            closeLeadModal();
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'success',
                    title: 'Enquiry Sent!',
                    text: data.message || '{{ \App\Models\Setting::isBrokerModuleEnabled() ? "The owner or agent has been notified and will contact you soon." : "The owner has been notified and will contact you soon." }}',
                    confirmButtonColor: '#4f46e5'
                });
            } else {
                alert(data.message || 'Enquiry sent successfully!');
            }
            form.reset();
        } else {
            const firstError = Object.values(data.errors || {})[0]?.[0];
            alert(firstError || data.message || 'Could not submit enquiry. Please check your inputs.');
        }
    } catch (err) {
        alert('Network error. Please try again.');
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="fa-solid fa-paper-plane text-xs"></i> <span>Submit Request</span>';
    }
}
</script>


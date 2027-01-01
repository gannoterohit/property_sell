@extends(Auth::user()->role === 'owner' ? 'layouts.owner' : (Auth::user()->role === 'broker' ? 'layouts.agent' : (Auth::user()->role === 'user' ? 'layouts.customer' : 'layouts.public')))
@section('title', (Auth::user()->role === 'owner' ? 'Room Listing Plans' : (Auth::user()->role === 'broker' ? 'Broker Listing Plans' : 'Contact Unlock Plans')) . ' - ' . \App\Models\Setting::get('website_name', 'RoomRental'))
@if(Auth::user()->role === 'owner')
    @push('styles')
    @if(!in_array(Auth::user()->role, ['owner', 'broker', 'user'], true))
<link rel="stylesheet" href="{{ asset('css/owner-theme.css') }}">
@endif
    @endpush
@endif
@push('styles')
<link rel="stylesheet" href="{{ asset('css/account-plans.css') }}">
@endpush
@php
    $role = Auth::user()->role;
    $isOwner = $role === 'owner';
    $isBroker = $role === 'broker';
    $isCustomer = $role === 'user';
    $limitField = ($isOwner || $isBroker) ? 'listing_limit' : 'contacts_limit';
    $usageType = ($isOwner || $isBroker) ? 'listing' : 'contact';
    $feeEnabledKey = ($isOwner || $isBroker) ? 'listing_fee_enabled' : 'unlock_fee_enabled';
    $feeEnabled = filter_var(\App\Models\Setting::get($feeEnabledKey, '0'), FILTER_VALIDATE_BOOLEAN);
    $promoEnabled = \App\Models\Setting::isEnabled('promo_enabled', true);
    $walletEnabled = \App\Models\Setting::isEnabled('wallet_enabled', true);
    $singleFee = $feeEnabled
        ? (float) \App\Models\Setting::get(($isOwner || $isBroker) ? 'listing_fee' : 'unlock_fee', ($isOwner || $isBroker) ? 199 : 49)
        : 0;
    $usedCredits = $activeSubscription?->usages()->where('usage_type', $usageType)->count() ?? 0;
    $activeLimit = $activeSubscription?->plan?->{$limitField};
    $remainingCredits = $activeLimit === -1 ? 'Unlimited' : max(0, (int) $activeLimit - $usedCredits);
    $contentSection = $isOwner ? 'owner-content' : ($isBroker ? 'broker-content' : ($isCustomer ? 'customer-content' : 'content'));
@endphp
@section($contentSection)
@php $user = Auth::user(); @endphp
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-10">
    @if($activeSubscription)
        <div class="mb-8 rounded-2xl border border-emerald-200 bg-emerald-50 p-5 sm:p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-center gap-4">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-600 text-white"><i class="fas fa-check"></i></span>
                    <div><p class="text-xs font-bold uppercase tracking-wider text-emerald-700">Current plan</p><h2 class="font-heading text-lg font-bold text-slate-950">{{ $activeSubscription->plan->name }}</h2></div>
                </div>
                <div class="grid grid-cols-2 gap-6 sm:text-right">
                    <div><p class="text-xs text-slate-500">Credits left</p><p class="text-lg font-extrabold text-slate-950">{{ $remainingCredits }}</p></div>
                    <div><p class="text-xs text-slate-500">Credits</p><p class="text-sm font-bold text-slate-900">{{ $remainingCredits }} available</p></div>
                </div>
            </div>
        </div>
    @endif

    @if(isset($coupons) && $coupons->isNotEmpty())
        <div class="mb-8 rounded-2xl border border-indigo-100 bg-gradient-to-r from-indigo-50/70 via-white to-indigo-50/40 p-5 shadow-sm">
            <div class="flex items-center gap-2 mb-3">
                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-indigo-600 text-white text-xs"><i class="fas fa-tags"></i></span>
                <h3 class="text-sm font-extrabold text-slate-900 uppercase tracking-wider">Available Promo Deals</h3>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach($coupons as $c)
                    <div class="flex items-center justify-between gap-3 rounded-xl border border-dashed border-indigo-200 bg-white p-3.5 shadow-sm hover:border-indigo-400 transition group">
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2">
                                <span class="rounded-md bg-indigo-50 px-2 py-0.5 text-xs font-black text-indigo-700 font-mono tracking-wider">{{ $c->code }}</span>
                                <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-extrabold text-emerald-700">{{ $c->discount_label }}</span>
                            </div>
                            <p class="mt-1 text-xs text-slate-600 truncate">{{ $c->title }}</p>
                            @if($c->min_order_value > 0)
                                <p class="text-[10px] text-slate-400">Min order ₹{{ number_format($c->min_order_value, 0) }}</p>
                            @endif
                        </div>
                        <button type="button" onclick="copyAndApply('{{ $c->code }}')" class="shrink-0 rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-bold text-slate-700 hover:bg-indigo-50 hover:text-indigo-600 transition" title="Copy code">
                            <i class="fas fa-copy text-[10px] mr-1"></i> Copy
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="mb-6 flex items-center justify-between gap-4">
        <div><h2 class="font-heading text-xl font-bold text-slate-950">Available plans</h2><p class="mt-1 text-sm text-slate-500">Transparent pricing. No automatic renewal.</p></div>
        <span class="hidden sm:inline-flex items-center gap-2 text-xs font-semibold text-slate-500"><i class="fas fa-shield-halved text-emerald-600"></i> Secure payment</span>
    </div>

    @if($plans->isEmpty())
        <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
            <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400"><i class="fas fa-box-open text-xl"></i></span>
            <h3 class="mt-4 font-heading text-lg font-bold text-slate-900">No plans available right now</h3>
            <p class="mt-2 text-sm text-slate-500">You can still use the single {{ $isBroker || $isOwner ? 'listing' : 'room unlock' }} option.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
            @foreach($plans as $plan)
                @php
                    $limit = (int) $plan->{$limitField};
                    $regularCost = $limit === -1 ? null : $limit * $singleFee;
                    $saving = $regularCost === null ? null : max(0, $regularCost - $plan->price);
                @endphp
                <article class="plan-card {{ $loop->iteration === 2 ? 'popular' : '' }}">
                    @if($loop->iteration === 2)
                        <span class="plan-badge">Most popular</span>
                    @endif
                    <div class="flex items-start justify-between gap-3">
                        <div><h3 class="font-heading text-lg font-bold text-slate-950">{{ $plan->name }}</h3><p class="mt-1 text-sm text-slate-500">Usage-based credits</p></div>
                         <span class="plan-icon"><i class="fas {{ $isOwner ? 'fa-house-circle-check' : 'fa-address-card' }}"></i></span>
                    </div>
                    <div class="mt-6 flex items-end gap-2"><span class="text-4xl font-extrabold tracking-tight text-slate-950">&#8377;{{ number_format($plan->price) }}</span><span class="pb-1 text-sm text-slate-500">one time</span></div>
                    <div class="mt-5 rounded-xl bg-slate-50 p-4">
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Includes</p>
                        <p class="mt-1 text-xl font-extrabold text-slate-950">{{ $limit === -1 ? 'Unlimited' : $limit }} {{ $isBroker ? 'broker listings' : ($isOwner ? 'room listings' : 'room unlocks') }}</p>
                        @if($saving > 0)<p class="mt-1 text-xs font-bold text-emerald-600">You save &#8377;{{ number_format($saving) }}</p>@endif
                    </div>
                    <ul class="my-6 space-y-3 text-sm text-slate-600">
                        <li class="flex gap-3"><i class="fas fa-check mt-1 text-emerald-600"></i><span>{{ $isBroker || $isOwner ? 'One credit for every new room' : 'One credit for every unlocked room' }}</span></li>
                        <li class="flex gap-3"><i class="fas fa-check mt-1 text-emerald-600"></i><span>Credits remain available until used</span></li>
                        <li class="flex gap-3"><i class="fas fa-check mt-1 text-emerald-600"></i><span>No automatic renewal</span></li>
                        @foreach(array_slice($plan->benefits ?? [], 0, 2) as $benefit)
                            <li class="flex gap-3"><i class="fas fa-check mt-1 text-emerald-600"></i><span>{{ $benefit }}</span></li>
                        @endforeach
                    </ul>
                     <button type="button" data-plan='@json(['id' => $plan->id, 'name' => $plan->name, 'price' => (float) $plan->price])' class="plan-btn {{ $loop->iteration === 2 ? 'primary' : 'secondary' }}">
                          Choose plan <i class="fas fa-arrow-right text-xs"></i>
                     </button>
                </article>
            @endforeach
        </div>
    @endif

    <div class="mt-8 grid sm:grid-cols-3 gap-3 text-sm text-slate-600">
        <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white p-4"><i class="fas fa-lock plan-trust-icon"></i> Secure checkout</div>
        <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white p-4"><i class="fas fa-receipt plan-trust-icon"></i> Payment history saved</div>
        <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white p-4"><i class="fas fa-headset plan-trust-icon"></i> Support available</div>
    </div>
</div>
@include('account.partials.page-styles')
<div id="planPaymentModal" class="fixed inset-0 z-[1100] hidden items-end sm:items-center justify-center bg-slate-950/60 p-0 sm:p-4 backdrop-blur-sm" role="dialog" aria-modal="true">
    <div class="w-full max-w-md rounded-t-3xl sm:rounded-2xl bg-white p-6 shadow-2xl space-y-4">
        <div class="flex items-start justify-between gap-4">
            <div>
                <p class="plan-modal-title">Complete purchase</p>
                <h3 id="selectedPlanName" class="mt-1 font-heading text-xl font-bold text-slate-950"></h3>
                <div class="flex items-center gap-2 mt-1">
                    <p id="selectedPlanPrice" class="text-sm font-semibold text-slate-500"></p>
                    <span id="couponDiscountBadge" class="hidden rounded-full bg-emerald-100 text-emerald-800 px-2 py-0.5 text-xs font-black"></span>
                </div>
            </div>
            <button onclick="closePlanPayment()" class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-100 text-slate-500 hover:bg-slate-200">
                <i class="fas fa-xmark"></i>
            </button>
        </div>

        @if($promoEnabled)
        {{-- Promo Code Section --}}
        <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-3">
            <label class="block text-xs font-bold text-slate-700 mb-1">Have a Promo Code?</label>
            <div id="couponInputGroup" class="space-y-2">
                <div class="flex gap-2">
                    <input type="text" id="couponCodeInput" placeholder="e.g. SAVE20"
                        class="flex-1 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-mono font-bold uppercase tracking-wider focus:ring-0 focus:border-indigo-500"
                        oninput="this.value = this.value.toUpperCase().replace(/[^A-Z0-9_]/g,'')">
                    <button type="button" onclick="applyCoupon()" id="applyCouponBtn"
                        class="rounded-lg admin-theme-bg px-3.5 py-1.5 text-xs font-bold text-white hover:opacity-90 transition">
                        Apply
                    </button>
                </div>
                @if(isset($coupons) && $coupons->isNotEmpty())
                    <div class="flex items-center gap-1.5 flex-wrap pt-1 border-t border-slate-200/60">
                        <span class="text-[10px] text-slate-400 font-semibold">Available:</span>
                        @foreach($coupons as $c)
                            <button type="button" onclick="applySpecificCode('{{ $c->code }}')"
                                class="inline-flex items-center gap-1 rounded-md border border-dashed border-indigo-300 bg-indigo-50/70 px-2 py-0.5 text-[10px] font-bold text-indigo-700 hover:bg-indigo-100 transition font-mono">
                                <span>{{ $c->code }}</span>
                                <span class="text-[9px] text-emerald-600 font-sans font-extrabold">({{ $c->discount_label }})</span>
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>
            <div id="appliedCouponInfo" class="hidden items-center justify-between mt-1 pt-1 border-t border-slate-200">
                <span id="couponSuccessMsg" class="text-xs font-bold text-emerald-700 flex items-center gap-1.5">
                    <i class="fas fa-check-circle"></i> <span id="couponSuccessText"></span>
                </span>
                <button type="button" onclick="removeCoupon()" class="text-xs font-bold text-red-500 hover:text-red-700">
                    Remove
                </button>
            </div>
            <p id="couponErrorMsg" class="hidden mt-1 text-xs font-bold text-red-600 flex items-center gap-1">
                <i class="fas fa-circle-exclamation text-[10px]"></i> <span id="couponErrorText"></span>
            </p>
        </div>
        @endif

        {{-- Payment Options --}}
        <div class="space-y-2.5 pt-1">
            <button onclick="purchasePlan('online')" id="payOnlineBtn" class="plan-pay-online flex w-full items-center justify-between rounded-xl p-4 text-left">
                <span class="flex items-center gap-3">
                    <i class="fas fa-credit-card"></i>
                    <span>
                        <strong class="block text-sm" id="payOnlineText">Pay online</strong>
                        <small class="text-indigo-100">UPI, card or net banking</small>
                    </span>
                </span>
                <i class="fas fa-arrow-right text-xs"></i>
            </button>
            @if($walletEnabled)
            <button onclick="purchasePlan('wallet')" id="payWalletBtn" class="flex w-full items-center justify-between rounded-xl border border-slate-200 p-4 text-left text-slate-900 hover:bg-slate-50">
                <span class="flex items-center gap-3">
                    <i class="fas fa-wallet plan-trust-icon"></i>
                    <span>
                        <strong class="block text-sm">Use wallet balance</strong>
                        <small class="text-slate-500">Available &#8377;{{ number_format(Auth::user()->wallet_balance ?? 0, 2) }}</small>
                    </span>
                </span>
                <i class="fas fa-arrow-right text-xs text-slate-400"></i>
            </button>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const planRazorpayKey = @js(\App\Models\Setting::get('razorpay_key', ''));
const userRole = @js(Auth::user()->role ?? 'user');
let selectedPlan = null;
let appliedCouponCode = null;
let currentDiscount = 0;

function openPlanPayment(id, name, price) {
    selectedPlan = { id, name, price: Number(price) };
    appliedCouponCode = null;
    currentDiscount = 0;
    resetCouponUI();
    document.getElementById('selectedPlanName').textContent = name;
    updatePriceDisplay();
    const modal = document.getElementById('planPaymentModal');
    modal.classList.remove('hidden'); modal.classList.add('flex');
}

function closePlanPayment() {
    const modal = document.getElementById('planPaymentModal');
    modal.classList.add('hidden'); modal.classList.remove('flex');
}

function resetCouponUI() {
    const couponCodeInput = document.getElementById('couponCodeInput');
    if (!couponCodeInput) return;

    couponCodeInput.value = '';
    document.getElementById('couponInputGroup').classList.remove('hidden');
    document.getElementById('appliedCouponInfo').classList.add('hidden');
    document.getElementById('appliedCouponInfo').classList.remove('flex');
    document.getElementById('couponErrorMsg').classList.add('hidden');
    document.getElementById('couponDiscountBadge').classList.add('hidden');
}

function updatePriceDisplay() {
    if (!selectedPlan) return;
    const couponDiscountBadge = document.getElementById('couponDiscountBadge');
    const finalAmount = Math.max(0, selectedPlan.price - currentDiscount);
    if (currentDiscount > 0) {
        document.getElementById('selectedPlanPrice').innerHTML = `<span class="line-through text-slate-400">&#8377;${selectedPlan.price.toLocaleString('en-IN')}</span> <strong class="text-emerald-700 text-base">&#8377;${finalAmount.toLocaleString('en-IN')}</strong>`;
        if (couponDiscountBadge) {
            couponDiscountBadge.textContent = `SAVED ₹${currentDiscount.toLocaleString('en-IN')}`;
            couponDiscountBadge.classList.remove('hidden');
        }
        document.getElementById('payOnlineText').textContent = finalAmount === 0 ? 'Activate Plan (FREE)' : `Pay ₹${finalAmount.toLocaleString('en-IN')} Online`;
    } else {
        document.getElementById('selectedPlanPrice').textContent = `₹${selectedPlan.price.toLocaleString('en-IN')} · one-time payment`;
        if (couponDiscountBadge) couponDiscountBadge.classList.add('hidden');
        document.getElementById('payOnlineText').textContent = 'Pay online';
    }
}

async function applyCoupon() {
    const couponCodeInput = document.getElementById('couponCodeInput');
    const btn = document.getElementById('applyCouponBtn');
    if (!couponCodeInput || !btn) return;

    const code = couponCodeInput.value.trim();
    if (!code || !selectedPlan) return;
    btn.disabled = true; btn.textContent = '...';
    document.getElementById('couponErrorMsg').classList.add('hidden');

    try {
        const context = userRole === 'owner' ? 'owner_plans' : (userRole === 'broker' ? 'broker_plans' : 'user_plans');
        const res = await fetch(@js(route('coupon.apply')), {
            method: 'POST',
            headers: {'Content-Type':'application/json','X-CSRF-TOKEN':@js(csrf_token()),'Accept':'application/json'},
            body: JSON.stringify({ code: code, amount: selectedPlan.price, context: context })
        });
        const data = await res.json();
        if (!res.ok || !data.valid) {
            document.getElementById('couponErrorText').textContent = data.message || 'Invalid coupon code';
            document.getElementById('couponErrorMsg').classList.remove('hidden');
            return;
        }

        appliedCouponCode = data.code;
        currentDiscount = Number(data.discount_amount);
        updatePriceDisplay();

        document.getElementById('couponInputGroup').classList.add('hidden');
        document.getElementById('couponSuccessText').textContent = `${data.code} applied! Saved ₹${data.discount_amount}`;
        document.getElementById('appliedCouponInfo').classList.remove('hidden');
        document.getElementById('appliedCouponInfo').classList.add('flex');
    } catch (err) {
        document.getElementById('couponErrorText').textContent = 'Error checking coupon';
        document.getElementById('couponErrorMsg').classList.remove('hidden');
    } finally {
        btn.disabled = false; btn.textContent = 'Apply';
    }
}

function removeCoupon() {
    appliedCouponCode = null;
    currentDiscount = 0;
    resetCouponUI();
    updatePriceDisplay();
}

function applySpecificCode(code) {
    const couponCodeInput = document.getElementById('couponCodeInput');
    if (!couponCodeInput) return;
    couponCodeInput.value = code;
    applyCoupon();
}

function copyAndApply(code) {
    navigator.clipboard.writeText(code).then(() => {
        toastr.success(`Code ${code} copied! Select any plan below to apply.`);
    });
}

async function purchasePlan(method) {
    if (!selectedPlan) return;
    const planId = selectedPlan.id;
    const coupon = appliedCouponCode;
    closePlanPayment();
    try {
        const response = await fetch(@js(route('subscription.purchase')), {
            method: 'POST',
            headers: {'Content-Type':'application/json','X-CSRF-TOKEN':@js(csrf_token()),'Accept':'application/json','X-Requested-With':'XMLHttpRequest'},
            body: JSON.stringify({ plan_id: planId, payment_method: method, coupon_code: coupon })
        });
        const data = await response.json();
        if (!response.ok || !data.success) throw new Error(data.message || 'Unable to purchase this plan');
        if (data.free_activated || data.wallet_used) {
            toastr.success(data.message || 'Plan activated successfully!');
            return setTimeout(() => location.reload(), 900);
        }
        await payForPlan(data.payment_id);
    } catch (error) { toastr.error(error.message || 'Something went wrong'); }
}

async function payForPlan(paymentId) {
    if (!planRazorpayKey) throw new Error('Online payment is not configured');
    const RazorpayClass = await loadRazorpaySDK();
    const orderResponse = await fetch(@js(route('razorpay.createOrder')), { method:'POST', headers:{'Content-Type':'application/json','X-CSRF-TOKEN':@js(csrf_token()),'Accept':'application/json'}, body:JSON.stringify({payment_id: paymentId}) });
    const order = await orderResponse.json();
    if (!orderResponse.ok || !order.success) throw new Error(order.message || 'Unable to start payment');
    new RazorpayClass({ key: planRazorpayKey, amount: order.amount * 100, currency:'INR', name:@js(\App\Models\Setting::get('website_name', 'RoomRental')), description:'Subscription Plan', order_id:order.order_id,
        handler: async function(result) {
            const verifyResponse = await fetch(@js(route('razorpay.verify')), { method: 'POST', headers: {'Content-Type':'application/json','X-CSRF-TOKEN':@js(csrf_token()),'Accept':'application/json','X-Requested-With':'XMLHttpRequest'}, body:JSON.stringify({...result, payment_id:paymentId}) });
            const verified = await verifyResponse.json();
            if (!verifyResponse.ok || verified.status !== 'success') return toastr.error(verified.message || 'Payment verification failed');
            toastr.success('Plan activated successfully'); setTimeout(() => location.reload(), 1000);
        }, theme:{color: '{{ \App\Models\Setting::get("primary_color", "#4F46E5") }}'}, prefill:{name:@js(Auth::user()->name), email:@js(Auth::user()->email)} }).open();
}

document.getElementById('planPaymentModal').addEventListener('click', e => { if (e.target.id === 'planPaymentModal') closePlanPayment(); });

document.querySelectorAll('[data-plan]').forEach(btn => {
    btn.addEventListener('click', () => {
        try {
            const plan = JSON.parse(btn.dataset.plan);
            openPlanPayment(plan.id, plan.name, plan.price);
        } catch (err) {
            console.error('Invalid plan data', err);
        }
    });
});
</script>
@endpush

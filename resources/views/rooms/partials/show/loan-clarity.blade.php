@php
    $isSell = $room->isForSell();
    $existingLoan = $room->feature('existing_loan_status', 'no_loan');
    $loanAvailable = $room->feature('bank_loan_available', true);
    $minDownPayment = (float) $room->feature('min_down_payment_pct', 20);
    $maxLoan = (float) $room->feature('max_loan_pct', 80);
    $approvedBanks = $room->feature('approved_banks', 'SBI, HDFC, ICICI, Axis Bank & Leading Nationalized Banks');

    $propPrice = (float) ($room->price ?: ($isSell ? $room->rent : 0));
    $estDownPayment = $propPrice > 0 ? round($propPrice * ($minDownPayment / 100)) : 0;
    $estMaxLoan = $propPrice > 0 ? round($propPrice * ($maxLoan / 100)) : 0;

    $siteHelpWa = \App\Models\Setting::get('contact_phone', '919009000000');
    $siteHelpWaDigits = preg_replace('/\D/', '', $siteHelpWa);
    if (strlen($siteHelpWaDigits) === 10) $siteHelpWaDigits = '91' . $siteHelpWaDigits;
@endphp

@if($isSell || $room->feature('existing_loan_status') || $room->feature('bank_loan_available'))
<div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 mb-4" id="propertyLoanClaritySection">
    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4 pb-3 border-b border-slate-100">
        <h2 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
            <span class="w-7 h-7 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-xs shadow-2xs">
                <i class="fas fa-building-columns"></i>
            </span>
            <span>Bank Loan & Property Title Clarity</span>
        </h2>
        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 text-xs font-bold border border-emerald-100">
            <i class="fas fa-check-double text-[10px]"></i> Clear Documentation
        </span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
        {{-- 1. Existing Loan / Title Status Card --}}
        <div class="p-4 rounded-xl border {{ $existingLoan === 'active_loan' ? 'border-amber-200/80 bg-amber-50/60' : 'border-emerald-200/80 bg-emerald-50/50' }}">
            <span class="text-[10px] font-bold uppercase tracking-wider {{ $existingLoan === 'active_loan' ? 'text-amber-800' : 'text-emerald-800' }} block mb-1.5">
                Property Mortgage & Title Status
            </span>
            <div class="flex items-start gap-2.5">
                @if($existingLoan === 'active_loan')
                    <span class="w-7 h-7 rounded-lg bg-amber-600 text-white flex items-center justify-center text-xs shrink-0 mt-0.5 shadow-2xs">
                        <i class="fas fa-file-invoice-dollar"></i>
                    </span>
                    <div>
                        <div class="text-sm font-extrabold text-amber-950">Active Bank Loan on Property</div>
                        <p class="text-xs text-amber-800 font-medium leading-relaxed mt-0.5">
                            Existing bank loan running. Buyer can opt for an easy <strong>Bank Balance Transfer</strong> or seller will clear loan before registry.
                        </p>
                    </div>
                @else
                    <span class="w-7 h-7 rounded-lg bg-emerald-600 text-white flex items-center justify-center text-xs shrink-0 mt-0.5 shadow-2xs">
                        <i class="fas fa-shield-check"></i>
                    </span>
                    <div>
                        <div class="text-sm font-extrabold text-emerald-950">100% Loan-Free & Clear Title</div>
                        <p class="text-xs text-emerald-800 font-medium leading-relaxed mt-0.5">
                            This property has no active bank mortgage or legal encumbrance. Ready for instant registry and hassle-free ownership transfer.
                        </p>
                    </div>
                @endif
            </div>
        </div>

        {{-- 2. New Bank Loan Eligibility Card --}}
        <div class="p-4 rounded-xl border border-indigo-100 bg-indigo-50/50">
            <span class="text-[10px] font-bold uppercase tracking-wider text-indigo-800 block mb-1.5">
                New Bank Loan & Down Payment Facility
            </span>
            <div class="flex items-start gap-2.5">
                <span class="w-7 h-7 rounded-lg bg-indigo-600 text-white flex items-center justify-center text-xs shrink-0 mt-0.5 shadow-2xs">
                    <i class="fas fa-hand-holding-dollar"></i>
                </span>
                <div class="space-y-1">
                    @if($loanAvailable)
                        <div class="text-sm font-extrabold text-indigo-950">
                            Up to {{ $maxLoan }}% Bank Loan Available
                            @if($estMaxLoan > 0)
                                <span class="text-xs font-bold text-indigo-700 block mt-0.5">(Up to ~₹{{ number_format($estMaxLoan) }} Loan Sanctionable)</span>
                            @endif
                        </div>
                        <p class="text-xs text-indigo-800 font-medium leading-relaxed">
                            Minimum Down Payment: <strong>{{ $minDownPayment }}%</strong>
                            @if($estDownPayment > 0)
                                <span>(~₹{{ number_format($estDownPayment) }})</span>
                            @endif
                            , rest funded via bank home loan.
                        </p>
                    @else
                        <div class="text-sm font-extrabold text-slate-900">Direct Full Settlement / Cash Deal</div>
                        <p class="text-xs text-slate-600 font-medium leading-relaxed">
                            Bank loan facility is not offered on this specific listing. Direct buyer settlement required.
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Approved Banks & Inquiry Footer --}}
    @if($loanAvailable)
    <div class="mt-4 pt-3.5 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
        <div class="text-slate-600">
            <strong class="text-slate-900">Pre-Approved / Major Banks:</strong>
            <span class="text-slate-700 font-medium">{{ $approvedBanks }}</span>
        </div>

        <a href="https://wa.me/{{ $siteHelpWaDigits }}?text={{ rawurlencode("Hello ApnaNest! I am inquiring about bank loan and registry papers for property '{$room->title}' (Sale Price: ₹{$room->displayPrice()}). Please connect me with seller/bank.") }}"
           target="_blank"
           rel="noopener"
           class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition shadow-2xs shrink-0">
            <i class="fa-brands fa-whatsapp text-sm"></i>
            <span>Ask About Loan Papers</span>
        </a>
    </div>
    @endif
</div>
@endif

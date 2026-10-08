<?php

namespace App\Services;

use App\Models\CouponUsage;
use App\Models\Enquiry;
use App\Models\Offer;
use App\Models\Payment;
use App\Models\Room;
use App\Models\Subscription;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentRevocationService
{
    /**
     * Revoke all business entitlements associated with a refunded or chargebacked payment.
     */
    public function revoke(Payment $payment, string $reason = 'Refund processed'): void
    {
        DB::transaction(function () use ($payment, $reason) {
            $payment->update(['status' => 'refunded']);

            // 1. Contact Unlock Revocation
            if ($payment->type === 'unlock' && $payment->reference_id) {
                Enquiry::where('payment_id', $payment->id)
                    ->orWhere(function ($q) use ($payment) {
                        $q->where('room_id', $payment->reference_id)
                          ->where('user_id', $payment->user_id);
                    })
                    ->update([
                        'unlocked' => false,
                        'unlocked_at' => null,
                        'notes' => 'Contact access revoked due to payment refund (' . $reason . ')',
                    ]);

                Log::info("Revoked contact unlock for room #{$payment->reference_id} / user #{$payment->user_id} due to refund.");
            }

            // 2. Featured Listing Revocation
            if (in_array($payment->type, ['featured', 'broker_featured'], true) && $payment->reference_id) {
                Room::whereKey($payment->reference_id)->update(['is_featured' => false]);
                Log::info("Revoked featured status for room #{$payment->reference_id} due to refund.");
            }

            // 3. Paid Listing Revocation
            if (in_array($payment->type, ['listing', 'broker_listing'], true) && $payment->reference_id) {
                Room::whereKey($payment->reference_id)->update([
                    'listing_fee_paid' => false,
                    'status' => 'inactive',
                ]);
                Log::info("Revoked active listing status for room #{$payment->reference_id} due to refund.");
            }

            // 4. Subscription Revocation
            if ($payment->type === 'subscription' && $payment->reference_id) {
                $subscription = Subscription::find($payment->reference_id);
                if ($subscription) {
                    $subscription->update(['status' => 'cancelled']);
                    Log::info("Cancelled subscription #{$subscription->id} for user #{$payment->user_id} due to refund.");
                }
            }

            // 5. Revert coupon usage if applied
            $usage = CouponUsage::where('used_in_id', $payment->reference_id)->first();
            if ($usage) {
                Offer::whereKey($usage->offer_id)->decrement('uses_count');
                $usage->delete();
            }
        });
    }
}

<?php

namespace App\Services;

use App\Models\BrokerListingCredit;
use App\Models\Enquiry;
use App\Models\Payment;
use App\Models\Room;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentFulfillmentService
{
    public function fulfill(Payment $payment): Payment
    {
        $payment = DB::transaction(function () use ($payment) {
            $lockedPayment = Payment::whereKey($payment->id)->lockForUpdate()->firstOrFail();

            if ($lockedPayment->status === 'completed') {
                return $lockedPayment;
            }

            if ($lockedPayment->status !== 'pending') {
                throw new \RuntimeException('Payment is no longer pending.');
            }

            $this->applyAction($lockedPayment);
            $lockedPayment->update(['status' => 'completed']);

            return $lockedPayment->fresh();
        });

        $user = User::find($payment->user_id);
        if ($user) {
            if ($payment->type === 'unlock' && $payment->reference_id) {
                $room = Room::find($payment->reference_id);
                if ($room) {
                    NotificationService::notifyContactUnlocked($user, $room);
                }
            }
            NotificationService::notifyPaymentSuccess($user, $payment);
        }

        return $payment;
    }

    private function applyAction(Payment $payment): void
    {
        if (in_array($payment->type, ['listing', 'broker_listing'], true)) {
            $query = Room::whereKey($payment->reference_id);
            if ($payment->type === 'broker_listing') {
                $query->where(function ($roomQuery) use ($payment) {
                    $roomQuery->where('broker_id', $payment->user_id)->orWhere('user_id', $payment->user_id);
                });
            } else {
                $query->where('user_id', $payment->user_id);
            }
            $room = $query->first();
            if (!$room) {
                throw new \RuntimeException('Listing room was not found or is not owned by the payer.');
            }

            $updateData = [
                'listing_fee_paid'   => true,
                'status'             => 'active',
                'listing_payment_id' => $payment->id,
                'expires_at'         => null,
            ];

            if ($room->listing_status === 'approved') {
                $updateData['listing_status'] = 'approved';
            }

            $room->update($updateData);
        } elseif (in_array($payment->type, ['featured', 'broker_featured'], true)) {
            // FIX BUG-PAY-01: 'broker_featured' was missing — both owner & broker featured payments
            // must set is_featured = true. The query already filters by user_id OR broker_id.
            $updated = Room::whereKey($payment->reference_id)
                ->where(function ($q) use ($payment) {
                    $q->where('user_id', $payment->user_id)
                      ->orWhere('broker_id', $payment->user_id);
                })
                ->update(['is_featured' => true]);
            if ($updated !== 1) {
                throw new \RuntimeException('Featured room was not found or is not owned by the payer.');
            }
        } elseif ($payment->type === 'unlock') {
            if (!Room::whereKey($payment->reference_id)->exists()) {
                throw new \RuntimeException('Unlock room was not found.');
            }
            Enquiry::updateOrCreate(
                ['room_id' => $payment->reference_id, 'user_id' => $payment->user_id],
                ['payment_id' => $payment->id, 'unlocked' => true, 'unlocked_at' => now()]
            );
        } elseif ($payment->type === 'subscription') {
            $subscription = Subscription::whereKey($payment->reference_id)
                ->where('user_id', $payment->user_id)->with('plan')->first();
            if (!$subscription || !$subscription->plan) {
                throw new \RuntimeException('Subscription was not found or is not owned by the payer.');
            }
            $subscription->update([
                'status'     => 'active',
                'payment_id' => $payment->id,
            ]);

            // FIX BUG-BIZ-01: Grant BrokerListingCredit when broker buys a subscription plan.
            // Previously this step was completely missing — brokers always had 0 credits
            // and could never activate a listing after purchasing a plan.
            $this->grantBrokerListingCredits($payment, $subscription);
        }
    }

    public function grantBrokerListingCredits(Payment $payment, ?Subscription $subscription = null): void
    {
        $subscription = $subscription ?: Subscription::whereKey($payment->reference_id)
            ->where('user_id', $payment->user_id)
            ->with('plan')
            ->first();

        if (!$subscription || !$subscription->plan) {
            return;
        }

        $buyer = User::find($payment->user_id);
        if (!$buyer || $buyer->role !== 'broker') {
            return;
        }

        $alreadyGranted = BrokerListingCredit::where('broker_id', $buyer->id)
            ->where('source', 'subscription')
            ->where('notes', 'like', '%subscription #' . $subscription->id . '%')
            ->exists();

        if ($alreadyGranted) {
            return;
        }

        $listingLimit = (int) ($subscription->plan->listing_limit ?? 0);
        if ($listingLimit <= 0) {
            return;
        }

        $expiresAt = $subscription->end_date
            ? $subscription->end_date->endOfDay()
            : now()->addDays((int) ($subscription->plan->duration_days ?? 30))->endOfDay();

        BrokerListingCredit::create([
            'broker_id'         => $buyer->id,
            'credits_purchased' => $listingLimit,
            'credits_remaining' => $listingLimit,
            'source'            => 'subscription',
            'type'              => 'listing',
            'expires_at'        => $expiresAt,
            'notes'             => 'Auto-granted on subscription #' . $subscription->id
                . ' | payment #' . $payment->id
                . ' | Plan: ' . $subscription->plan->name,
        ]);

        Log::info('[BrokerListingCredit] Granted ' . $listingLimit . ' credits to broker #'
            . $buyer->id . ' for subscription #' . $subscription->id);
    }
}
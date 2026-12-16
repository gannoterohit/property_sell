<?php

namespace App\Services;

use App\Models\BrokerListingCredit;
use App\Models\BrokerSetting;
use App\Models\Payment;
use App\Models\Room;
use App\Models\Setting;
use App\Models\Subscription;
use App\Models\SubscriptionUsage;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ListingPaymentService
{
    /**
     * Process listing charges, package credits, subscriptions, or gateway order for a room.
     */
    public function processListingCharge(User $user, Room $room, bool $isBroker, ?string $paymentMethod = null): array
    {
        // 1. Notify broker if remaining credits are low
        if ($isBroker) {
            try {
                $creditRecord = BrokerListingCredit::where('broker_id', $user->id)
                    ->where('credits_remaining', '>', 0)
                    ->where(function ($q) {
                        $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
                    })
                    ->first();
                $remaining = $creditRecord ? $creditRecord->credits_remaining : 0;
                if ($remaining <= 1) {
                    NotificationService::notifyLowListingCredits($user, $remaining);
                }
            } catch (\Throwable $e) {
                report($e);
            }
        }

        // 2. Check if listing fees are globally enabled
        $listingFeeEnabled = filter_var(Setting::get('listing_fee_enabled', '0'), FILTER_VALIDATE_BOOLEAN);

        // 3. Broker-specific listing fee and free quota logic
        $brokerListingChargesEnabled = BrokerSetting::isEnabled('broker_listing_charges_enabled', false);

        if ($isBroker) {
            if (!$brokerListingChargesEnabled) {
                $listingFeeEnabled = false;
            } else {
                $freeQuota = (int) BrokerSetting::get('broker_free_listing_limit', 0);
                if ($freeQuota > 0) {
                    $existingBrokerRooms = Room::where('broker_id', $user->id)
                        ->where('id', '!=', $room->id)
                        ->count();
                    if ($existingBrokerRooms < $freeQuota) {
                        $listingFeeEnabled = false; // Eligible under free listing quota
                    }
                }
            }
        }

        return DB::transaction(function () use ($user, $room, $isBroker, $paymentMethod, $listingFeeEnabled): array {
            // 4. Free Listing Mode
            if (!$listingFeeEnabled) {
                $payment = Payment::create([
                    'user_id'      => $user->id,
                    'type'         => $isBroker ? 'broker_listing' : 'listing',
                    'amount'       => 0,
                    'gateway'      => 'free',
                    'reference_id' => $room->id,
                    'status'       => 'completed',
                ]);

                $room->update([
                    'listing_payment_id' => $payment->id,
                    'listing_fee_paid'   => true,
                    'status'             => app(ListingStatusPolicy::class)->statusAfterPayment($room->listing_status),
                ]);

                return [
                    'is_free'          => true,
                    'requires_payment' => false,
                    'payment'          => $payment,
                    'amount'           => 0,
                    'message'          => 'Room submitted. It will be visible after Admin approval.',
                ];
            }

            // 5. Check Broker Listing Credits
            if ($isBroker) {
                $credits = BrokerListingCredit::where('broker_id', $user->id)
                    ->where('credits_remaining', '>', 0)
                    ->where(function ($q) {
                        $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
                    })
                    ->whereIn('type', ['listing', 'paid'])
                    ->lockForUpdate()
                    ->first();

                if ($credits) {
                    $credits->decrement('credits_remaining', 1);

                    $payment = Payment::create([
                        'user_id'      => $user->id,
                        'type'         => 'broker_listing',
                        'amount'       => 0,
                        'gateway'      => 'credit',
                        'reference_id' => $room->id,
                        'status'       => 'completed',
                    ]);

                    $room->update([
                        'listing_payment_id' => $payment->id,
                        'listing_fee_paid'   => true,
                        'status'             => app(ListingStatusPolicy::class)->statusAfterPayment($room->listing_status),
                    ]);

                    return [
                        'is_free'          => true,
                        'requires_payment' => false,
                        'payment'          => $payment,
                        'amount'           => 0,
                        'message'          => '1 listing credit was used. Your listing is pending Admin approval before it can go live.',
                    ];
                }
            }

            // 6. Check Active Subscription (Owner or Broker)
            $subQuery = Subscription::where('user_id', $user->id)
                ->where('status', 'active')
                ->whereHas('plan', fn ($q) => $q->where('type', $isBroker ? 'broker' : 'owner')->where('is_active', true))
                ->lockForUpdate()
                ->with('plan');

            $activeSubscription = $subQuery->first();

            if ($activeSubscription && $activeSubscription->plan) {
                $usedListings = $activeSubscription->usages()->where('usage_type', 'listing')->count();
                $totalListings = $activeSubscription->plan->listing_limit ?? 0;
                $remaining = ($totalListings === -1) ? 9999 : max(0, $totalListings - $usedListings);

                if ($remaining > 0 || $totalListings === -1) {
                    SubscriptionUsage::create([
                        'subscription_id' => $activeSubscription->id,
                        'user_id'         => $user->id,
                        'room_id'         => $room->id,
                        'usage_type'      => 'listing',
                        'used_at'         => now(),
                    ]);

                    $payment = Payment::create([
                        'user_id'      => $user->id,
                        'type'         => $isBroker ? 'broker_listing' : 'listing',
                        'amount'       => 0,
                        'gateway'      => 'subscription',
                        'reference_id' => $room->id,
                        'status'       => 'completed',
                    ]);

                    $room->update([
                        'listing_payment_id' => $payment->id,
                        'listing_fee_paid'   => true,
                        'status'             => app(ListingStatusPolicy::class)->statusAfterPayment($room->listing_status),
                    ]);

                    return [
                        'is_free'          => true,
                        'requires_payment' => false,
                        'payment'          => $payment,
                        'amount'           => 0,
                        'message'          => 'Your subscription quota was used. Your listing is pending Admin approval before it can go live.',
                    ];
                }
            }

            // 7. Calculate Configured Fee
            $listingFee = $isBroker
                ? (float) BrokerSetting::get('broker_per_listing_charge', 199)
                : (float) Setting::get('listing_fee', 199);

            // 8. Handle Wallet Payment
            if ($paymentMethod === 'wallet') {
                $lockedUser = User::whereKey($user->id)->lockForUpdate()->first();

                if ($lockedUser && $lockedUser->wallet_balance >= $listingFee) {
                    $lockedUser->decrement('wallet_balance', $listingFee);
                    $lockedUser->refresh();

                    $payment = Payment::create([
                        'user_id'      => $lockedUser->id,
                        'type'         => $isBroker ? 'broker_listing' : 'listing',
                        'amount'       => $listingFee,
                        'gateway'      => 'wallet',
                        'reference_id' => $room->id,
                        'status'       => 'completed',
                    ]);

                    $room->update([
                        'listing_payment_id' => $payment->id,
                        'listing_fee_paid'   => true,
                        'status'             => app(ListingStatusPolicy::class)->statusAfterPayment($room->listing_status),
                    ]);

                    return [
                        'is_free'          => false,
                        'requires_payment' => false,
                        'payment'          => $payment,
                        'amount'           => $listingFee,
                        'message'          => 'Listing fee paid successfully using wallet balance. Your listing is pending Admin approval before it can go live.',
                    ];
                }
            }

            // 9. Online Payment Required (Pending Razorpay Order Record)
            $payment = Payment::create([
                'user_id'      => $user->id,
                'type'         => $isBroker ? 'broker_listing' : 'listing',
                'amount'       => $listingFee,
                'gateway'      => 'razorpay',
                'reference_id' => $room->id,
                'status'       => 'pending',
            ]);

            return [
                'is_free'          => false,
                'requires_payment' => true,
                'payment'          => $payment,
                'amount'           => $listingFee,
                'message'          => 'Complete payment. Your listing will remain pending until Admin approval.',
            ];
        });
    }

    /**
     * Check if a broker is entitled to list (via free quota or package credit), and consume credit if needed.
     * Returns true if eligible/consumed, false if listing payment is required.
     */
    public function checkAndConsumeBrokerListingAllowance(User $broker): bool
    {
        $brokerListingChargesEnabled = BrokerSetting::isEnabled('broker_listing_charges_enabled', false);
        if (!$brokerListingChargesEnabled) {
            return true;
        }

        $freeQuota = (int) BrokerSetting::get('broker_free_listing_limit', 0);
        $existingBrokerRooms = Room::where('broker_id', $broker->id)->count();

        if ($freeQuota > 0 && $existingBrokerRooms < $freeQuota) {
            return true;
        }

        return DB::transaction(function () use ($broker) {
            $credit = BrokerListingCredit::where('broker_id', $broker->id)
                ->where('credits_remaining', '>', 0)
                ->where(function ($q) {
                    $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
                })
                ->whereIn('type', ['listing', 'paid'])
                ->lockForUpdate()
                ->first();

            if ($credit) {
                $credit->decrement('credits_remaining', 1);
                return true;
            }

            return false;
        });
    }
}


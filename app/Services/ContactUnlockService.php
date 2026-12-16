<?php

namespace App\Services;

use App\Models\Enquiry;
use App\Models\Offer;
use App\Models\Payment;
use App\Models\Room;
use App\Models\Setting;
use App\Models\Subscription;
use App\Models\SubscriptionUsage;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ContactUnlockService
{
    public const SAFETY_DISCLAIMER = 'Suraksha Salah: Never pay any advance token money, visit charges, or deposit before physically inspecting the property. ApnaNest provides verified host contacts for direct enquiry only.';

    /**
     * Process contact unlock request for a user and room.
     */
    public function processUnlock(User $user, Room $room, ?string $paymentMethod = null, ?string $couponCode = null): array
    {
        // 1. Module guards
        if ($room->isForSell() && !Setting::isSellEnabled()) {
            return [
                'success' => false,
                'status'  => 'error',
                'code'    => 403,
                'message' => 'Property sale module is currently disabled by administrator.',
                'data'    => [],
            ];
        }

        if ($room->isForRent() && !Setting::isRentEnabled()) {
            return [
                'success' => false,
                'status'  => 'error',
                'code'    => 403,
                'message' => 'Property rental module is currently disabled by administrator.',
                'data'    => [],
            ];
        }

        // 2. Listing availability guard
        if ($room->status !== 'active' || $room->listing_status !== 'approved' || !$room->listing_fee_paid) {
            return [
                'success' => false,
                'status'  => 'error',
                'code'    => 422,
                'message' => 'This room is not available for contact unlock.',
                'data'    => [],
            ];
        }

        $contactPerson = $room->listing_type === 'broker' ? ($room->broker ?: $room->owner) : $room->owner;
        $contact = $contactPerson?->phone ?: ($contactPerson?->email ?: '');

        // 3. Self-ownership check
        if ($user->id === $room->user_id || $user->id === $room->broker_id) {
            return [
                'success' => true,
                'status'  => 'already_unlocked',
                'code'    => 200,
                'message' => 'You are the owner of this listing.',
                'data'    => [
                    'contact'          => $contact,
                    'already_unlocked' => true,
                    'is_owner'         => true,
                    'safety_notice'    => self::SAFETY_DISCLAIMER,
                ],
            ];
        }

        DB::beginTransaction();
        try {
            $lockedUser = User::whereKey($user->id)->lockForUpdate()->firstOrFail();

            $existingEnquiry = Enquiry::where('user_id', $user->id)
                ->where('room_id', $room->id)
                ->lockForUpdate()
                ->first();

            if ($existingEnquiry && $existingEnquiry->unlocked) {
                DB::commit();
                return [
                    'success' => true,
                    'status'  => 'already_unlocked',
                    'code'    => 200,
                    'message' => 'Contact already unlocked.',
                    'data'    => [
                        'contact'          => $contact,
                        'already_unlocked' => true,
                        'safety_notice'    => self::SAFETY_DISCLAIMER,
                    ],
                ];
            }

            // 5. Free-launch mode (unlock fee disabled)
            $unlockFeeEnabled = filter_var(Setting::get('unlock_fee_enabled', '0'), FILTER_VALIDATE_BOOLEAN);
            if (!$unlockFeeEnabled) {
                $payment = Payment::create([
                    'user_id'      => $user->id,
                    'type'         => 'unlock',
                    'amount'       => 0,
                    'gateway'      => 'free',
                    'reference_id' => $room->id,
                    'status'       => 'completed',
                ]);

                Enquiry::updateOrCreate(
                    ['user_id' => $user->id, 'room_id' => $room->id],
                    ['payment_id' => $payment->id, 'unlocked' => true, 'unlocked_at' => now()]
                );

                DB::commit();
                NotificationService::notifyContactUnlocked($user, $room);

                return [
                    'success' => true,
                    'status'  => 'unlocked',
                    'code'    => 200,
                    'message' => 'Contact unlocked successfully (Free).',
                    'data'    => [
                        'contact'          => $contact,
                        'already_unlocked' => true,
                        'free_unlock'      => true,
                        'safety_notice'    => self::SAFETY_DISCLAIMER,
                    ],
                ];
            }

            // 6. Active subscription check (quota based)
            $activeSubscription = Subscription::where('user_id', $user->id)
                ->where('status', 'active')
                ->whereHas('plan', fn ($q) => $q->where('type', 'user')->where('is_active', true))
                ->lockForUpdate()
                ->with('plan')
                ->first();

            if ($activeSubscription && $activeSubscription->plan && $activeSubscription->plan->type === 'user') {
                $usedContacts = $activeSubscription->usages()->where('usage_type', 'contact')->count();
                $totalContacts = $activeSubscription->plan->contacts_limit ?? 0;
                $remaining = ($totalContacts === -1) ? 9999 : max(0, $totalContacts - $usedContacts);

                if ($remaining > 0 || $totalContacts === -1) {
                    SubscriptionUsage::create([
                        'subscription_id' => $activeSubscription->id,
                        'user_id'         => $user->id,
                        'room_id'         => $room->id,
                        'usage_type'      => 'contact',
                        'used_at'         => now(),
                    ]);

                    $payment = Payment::create([
                        'user_id'      => $user->id,
                        'type'         => 'unlock',
                        'amount'       => 0,
                        'gateway'      => 'subscription',
                        'reference_id' => $room->id,
                        'status'       => 'completed',
                    ]);

                    Enquiry::updateOrCreate(
                        ['user_id' => $user->id, 'room_id' => $room->id],
                        ['payment_id' => $payment->id, 'unlocked' => true, 'unlocked_at' => now()]
                    );

                    DB::commit();
                    NotificationService::notifyContactUnlocked($user, $room);

                    return [
                        'success' => true,
                        'status'  => 'unlocked',
                        'code'    => 200,
                        'message' => 'Unlocked via subscription.',
                        'data'    => [
                            'contact'            => $contact,
                            'already_unlocked'   => true,
                            'subscription_used'  => true,
                            'remaining_contacts' => $remaining - 1,
                            'safety_notice'      => self::SAFETY_DISCLAIMER,
                        ],
                    ];
                }
            }

            // 7. Free referral credits check (pessimistic lock)
            if ($lockedUser->free_unlocks > 0) {
                $lockedUser->decrement('free_unlocks', 1);
                $lockedUser->refresh();

                $payment = Payment::create([
                    'user_id'      => $lockedUser->id,
                    'type'         => 'unlock',
                    'amount'       => 0,
                    'gateway'      => 'free_credit',
                    'reference_id' => $room->id,
                    'status'       => 'completed',
                ]);

                Enquiry::updateOrCreate(
                    ['user_id' => $lockedUser->id, 'room_id' => $room->id],
                    ['payment_id' => $payment->id, 'unlocked' => true, 'unlocked_at' => now()]
                );

                DB::commit();
                NotificationService::notifyContactUnlocked($lockedUser, $room);

                return [
                    'success' => true,
                    'status'  => 'unlocked',
                    'code'    => 200,
                    'message' => 'Unlocked with free referral credit.',
                    'data'    => [
                        'contact'           => $contact,
                        'already_unlocked'  => true,
                        'free_credit_used'  => true,
                        'remaining_credits' => (int) $lockedUser->free_unlocks,
                        'safety_notice'     => self::SAFETY_DISCLAIMER,
                    ],
                ];
            }

            // 8. Base fee & Coupon discount calculation
            $unlockFee = (float) Setting::get('unlock_fee', 49);
            $appliedOffer = null;
            $discountAmount = 0.0;
            $finalUnlockFee = $unlockFee;

            if (!empty($couponCode)) {
                if (!Setting::isEnabled('promo_enabled', true)) {
                    DB::rollBack();
                    return [
                        'success' => false,
                        'status'  => 'error',
                        'code'    => 422,
                        'message' => 'Coupons and promo codes are currently disabled.',
                        'data'    => [],
                    ];
                }

                $code = strtoupper(trim($couponCode));
                $offer = Offer::where('code', $code)->first();
                if ($offer) {
                    $check = $offer->canBeUsedBy($user->id, 'unlocks', $unlockFee);
                    if ($check['valid']) {
                        $appliedOffer = $offer;
                        $discountAmount = $offer->calculateDiscount($unlockFee);
                        $finalUnlockFee = max(0, $unlockFee - $discountAmount);
                    }
                }
            }

            // 9. 100% Coupon Scenario
            if ($finalUnlockFee <= 0 && $appliedOffer) {
                $payment = Payment::create([
                    'user_id'      => $user->id,
                    'type'         => 'unlock',
                    'amount'       => 0,
                    'gateway'      => 'coupon_100_percent',
                    'reference_id' => $room->id,
                    'status'       => 'completed',
                ]);

                Enquiry::updateOrCreate(
                    ['user_id' => $user->id, 'room_id' => $room->id],
                    ['payment_id' => $payment->id, 'unlocked' => true, 'unlocked_at' => now()]
                );

                $appliedOffer->recordUsage($user->id, 'unlock', $room->id, $unlockFee, $discountAmount);

                DB::commit();
                NotificationService::notifyContactUnlocked($user, $room);

                return [
                    'success' => true,
                    'status'  => 'unlocked',
                    'code'    => 200,
                    'message' => 'Unlocked with 100% coupon discount.',
                    'data'    => [
                        'contact'          => $contact,
                        'already_unlocked' => true,
                        'coupon_discount'  => $discountAmount,
                        'safety_notice'    => self::SAFETY_DISCLAIMER,
                    ],
                ];
            }

            // 10. Wallet balance deduction
            if ($paymentMethod === 'wallet') {
                if (!Setting::isEnabled('wallet_enabled', true)) {
                    DB::rollBack();
                    return [
                        'success' => false,
                        'status'  => 'error',
                        'code'    => 503,
                        'message' => 'Wallet payments are currently disabled.',
                        'data'    => [],
                    ];
                }

                // $lockedUser is guaranteed non-null here (fetched via firstOrFail in Step 7);
                // this guard is defensive-only in case of future code restructuring.
                if ($lockedUser && $lockedUser->wallet_balance >= $finalUnlockFee) {
                    $lockedUser->decrement('wallet_balance', $finalUnlockFee);
                    $lockedUser->refresh();

                    $payment = Payment::create([
                        'user_id'      => $lockedUser->id,
                        'type'         => 'unlock',
                        'amount'       => $finalUnlockFee,
                        'gateway'      => 'wallet',
                        'reference_id' => $room->id,
                        'status'       => 'completed',
                    ]);

                    Enquiry::updateOrCreate(
                        ['user_id' => $lockedUser->id, 'room_id' => $room->id],
                        [
                            'payment_id'  => $payment->id,
                            'unlocked'    => true,
                            'unlocked_at' => now(),
                            'notes'       => 'Unlocked via Wallet Balance Deduction',
                        ]
                    );

                    if ($appliedOffer) {
                        $appliedOffer->recordUsage($lockedUser->id, 'unlock', $room->id, $unlockFee, $discountAmount);
                    }

                    DB::commit();
                    NotificationService::notifyContactUnlocked($lockedUser, $room);

                    return [
                        'success' => true,
                        'status'  => 'unlocked',
                        'code'    => 200,
                        'message' => 'Unlocked via wallet balance.',
                        'data'    => [
                            'contact'          => $contact,
                            'already_unlocked' => true,
                            'wallet_used'      => true,
                            'new_balance'      => (float) $lockedUser->wallet_balance,
                            'coupon_discount'  => $discountAmount,
                            'safety_notice'    => self::SAFETY_DISCLAIMER,
                        ],
                    ];
                }

                DB::rollBack();
                return [
                    'success' => false,
                    'status'  => 'error',
                    'code'    => 422,
                    'message' => 'Insufficient wallet balance.',
                    'data'    => [],
                ];
            }

            // 11. Online Payment Required (Razorpay Pending Order Record)
            $payment = Payment::create([
                'user_id'      => $user->id,
                'type'         => 'unlock',
                'amount'       => $finalUnlockFee,
                'gateway'      => 'razorpay',
                'reference_id' => $room->id,
                'status'       => 'pending',
            ]);

            DB::commit();

            return [
                'success' => true,
                'status'  => 'payment_required',
                'code'    => 200,
                'message' => 'Payment required to unlock contact details.',
                'data'    => [
                    'payment_id'        => $payment->id,
                    'payment_record_id' => $payment->id,
                    'room_id'           => $room->id,
                    'amount'            => $finalUnlockFee,
                    'original_amount'   => $unlockFee,
                    'discount_amount'   => $discountAmount,
                    'safety_notice'     => self::SAFETY_DISCLAIMER,
                ],
            ];
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);

            return [
                'success' => false,
                'status'  => 'error',
                'code'    => 500,
                'message' => 'Unable to unlock contact details. Please try again.',
                'data'    => [],
            ];
        }
    }
}

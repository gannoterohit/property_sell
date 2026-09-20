<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseApiController;
use App\Models\Room;
use App\Models\User;
use App\Models\Enquiry;
use App\Models\Payment;
use App\Models\Setting;
use App\Models\SubscriptionUsage;
use App\Models\Offer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ApiUnlockController extends BaseApiController
{
    public const SAFETY_DISCLAIMER = 'Suraksha Salah: Never pay any advance token money, visit charges, or deposit before physically inspecting the property. ApnaNest provides verified host contacts for direct enquiry only.';

    /**
     * Unlock room contact details
     */
    public function unlock(Request $request, $id)
    {
        $request->validate([
            'payment_method' => 'nullable|in:wallet,online',
            'coupon_code'    => 'nullable|string|max:30',
        ]);

        $room = Room::with(['owner', 'broker'])
            ->where(function ($q) use ($id) {
                if (is_numeric($id)) {
                    $q->where('id', $id)->orWhere('slug', $id);
                } else {
                    $q->where('slug', $id);
                }
            })
            ->first();

        if (!$room) {
            return $this->sendError('Room not found');
        }
        if ($room->status !== 'active' || $room->listing_status !== 'approved' || !$room->listing_fee_paid) {
            return $this->sendError('This room is not available for contact unlock', [], 422);
        }

        $contactPerson = $room->listing_type === 'broker' ? ($room->broker ?: $room->owner) : $room->owner;
        $contactInfo = $contactPerson?->phone ?: ($contactPerson?->email ?: '');

        if (Auth::id() === $room->user_id || Auth::id() === $room->broker_id) {
            return $this->sendSuccess([
                'contact'       => $contactInfo,
                'safety_notice' => self::SAFETY_DISCLAIMER,
            ], 'You are the owner of this room');
        }

        $existingEnquiry = Enquiry::where('user_id', Auth::id())
            ->where('room_id', $room->id)
            ->where('unlocked', true)
            ->first();

        if ($existingEnquiry) {
            return $this->sendSuccess([
                'contact'       => $contactInfo,
                'safety_notice' => self::SAFETY_DISCLAIMER,
            ], 'Already unlocked');
        }

        DB::beginTransaction();
        try {
            $unlockFeeEnabled = filter_var(Setting::get('unlock_fee_enabled', '0'), FILTER_VALIDATE_BOOLEAN);
            if (!$unlockFeeEnabled) {
                $payment = Payment::create([
                    'user_id' => Auth::id(),
                    'type' => 'unlock',
                    'amount' => 0,
                    'gateway' => 'free',
                    'reference_id' => $room->id,
                    'status' => 'completed',
                ]);
                Enquiry::updateOrCreate(
                    ['user_id' => Auth::id(), 'room_id' => $room->id],
                    ['payment_id' => $payment->id, 'unlocked' => true, 'unlocked_at' => now()]
                );
                DB::commit();
                \App\Services\NotificationService::notifyContactUnlocked(Auth::user(), $room);

                return $this->sendSuccess([
                    'contact'       => $contactInfo,
                    'free_unlock'   => true,
                    'safety_notice' => self::SAFETY_DISCLAIMER,
                ], 'Unlocked for free');
            }

            $activeSubscription = \App\Models\Subscription::where('user_id', Auth::id())
                ->where('status', 'active')
                ->whereHas('plan', fn ($q) => $q->where('type', 'user')->where('is_active', true))
                ->lockForUpdate()
                ->with('plan')
                ->first();

            if ($activeSubscription && $activeSubscription->plan && $activeSubscription->plan->type === 'user') {
                $usedContacts = $activeSubscription->usages()->where('usage_type', 'contact')->count();

                $totalContacts = $activeSubscription->plan->contacts_limit ?? 0;
                $remaining = ($totalContacts === -1) ? 9999 : max(0, $totalContacts - $usedContacts);

                if ($remaining > 0) {
                    Enquiry::updateOrCreate(['user_id' => Auth::id(), 'room_id' => $room->id], ['unlocked' => true, 'unlocked_at' => now()]);
                    SubscriptionUsage::firstOrCreate(
                        ['subscription_id' => $activeSubscription->id, 'usage_type' => 'contact', 'room_id' => $room->id],
                        ['user_id' => Auth::id(), 'used_at' => now()]
                    );

                    DB::commit();
                    \App\Services\NotificationService::notifyContactUnlocked(Auth::user(), $room);

                    return $this->sendSuccess([
                        'contact'            => $contactInfo,
                        'subscription_used'  => true,
                        'remaining_contacts' => $remaining - 1,
                        'safety_notice'      => self::SAFETY_DISCLAIMER,
                    ], 'Unlocked via subscription');
                }
            }

            $user = User::whereKey(Auth::id())->lockForUpdate()->first();

            if ($user->free_unlocks > 0) {
                $user->decrement('free_unlocks', 1);
                $user->refresh();

                $payment = Payment::create([
                    'user_id' => $user->id,
                    'type' => 'unlock',
                    'amount' => 0,
                    'gateway' => 'free_credit',
                    'reference_id' => $room->id,
                    'status' => 'completed',
                ]);
                Enquiry::updateOrCreate(
                    ['user_id' => $user->id, 'room_id' => $room->id],
                    ['payment_id' => $payment->id, 'unlocked' => true, 'unlocked_at' => now()]
                );

                DB::commit();
                \App\Services\NotificationService::notifyContactUnlocked(Auth::user(), $room);

                return $this->sendSuccess([
                    'contact' => $contactInfo,
                    'free_credit_used' => true,
                    'remaining_credits' => (int) $user->free_unlocks,
                ], 'Unlocked with free credit');
            }

            $unlockFee = (float) Setting::get('unlock_fee', 49);

            $appliedOffer = null;
            $discountAmount = 0.0;
            $finalUnlockFee = $unlockFee;

            if ($request->filled('coupon_code')) {
                $code = strtoupper(trim($request->input('coupon_code')));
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

            if ($finalUnlockFee <= 0 && $appliedOffer) {
                $payment = Payment::create([
                    'user_id' => $user->id,
                    'type' => 'unlock',
                    'amount' => 0,
                    'gateway' => 'coupon_100_percent',
                    'reference_id' => $room->id,
                    'status' => 'completed',
                ]);
                Enquiry::updateOrCreate(
                    ['user_id' => $user->id, 'room_id' => $room->id],
                    ['payment_id' => $payment->id, 'unlocked' => true, 'unlocked_at' => now()]
                );
                $appliedOffer->recordUsage($user->id, 'unlock', $room->id, $unlockFee, $discountAmount);

                DB::commit();
                \App\Services\NotificationService::notifyContactUnlocked(Auth::user(), $room);

                return $this->sendSuccess([
                    'contact' => $contactInfo,
                    'coupon_discount' => $discountAmount,
                ], 'Unlocked with coupon discount');
            }

            if ($request->payment_method === 'wallet') {
                if ($user->wallet_balance >= $finalUnlockFee) {
                    $user->decrement('wallet_balance', $finalUnlockFee);
                    $user->refresh();

                    $payment = Payment::create([
                        'user_id' => $user->id,
                        'type' => 'unlock',
                        'amount' => $finalUnlockFee,
                        'gateway' => 'wallet',
                        'reference_id' => $room->id,
                        'status' => 'completed',
                    ]);

                    Enquiry::updateOrCreate(
                        ['user_id' => $user->id, 'room_id' => $room->id],
                        [
                            'payment_id' => $payment->id,
                            'unlocked' => true,
                            'unlocked_at' => now(),
                            'notes' => 'Unlocked via Wallet Balance Deduction',
                        ]
                    );

                    if ($appliedOffer) {
                        $appliedOffer->recordUsage($user->id, 'unlock', $room->id, $unlockFee, $discountAmount);
                    }

                    DB::commit();
                    \App\Services\NotificationService::notifyContactUnlocked(Auth::user(), $room);

                    return $this->sendSuccess([
                        'contact'         => $contactInfo,
                        'new_balance'     => (float) $user->wallet_balance,
                        'coupon_discount' => $discountAmount,
                        'safety_notice'   => self::SAFETY_DISCLAIMER,
                    ], 'Unlocked via wallet');
                } else {
                    DB::rollBack();
                    return $this->sendError('Insufficient wallet balance', [], 422);
                }
            }

            if ($unlockFee <= 0) {
                $payment = Payment::create([
                    'user_id' => Auth::id(),
                    'type' => 'unlock',
                    'amount' => 0,
                    'gateway' => 'free',
                    'reference_id' => $room->id,
                    'status' => 'completed',
                ]);
                Enquiry::updateOrCreate(
                    ['user_id' => Auth::id(), 'room_id' => $room->id],
                    [
                        'payment_id' => $payment->id,
                        'unlocked' => true,
                        'unlocked_at' => now(),
                        'notes' => 'Unlocked for free',
                    ]
                );
                DB::commit();
                \App\Services\NotificationService::notifyContactUnlocked(Auth::user(), $room);
                return $this->sendSuccess([
                    'contact'       => $contactInfo,
                    'safety_notice' => self::SAFETY_DISCLAIMER,
                ], 'Unlocked for free');
            }

            $payment = Payment::create([
                'user_id' => Auth::id(),
                'type' => 'unlock',
                'amount' => $finalUnlockFee,
                'gateway' => 'razorpay',
                'reference_id' => $room->id,
                'status' => 'pending',
            ]);
            Enquiry::updateOrCreate(['user_id' => Auth::id(), 'room_id' => $room->id], ['payment_id' => $payment->id, 'unlocked' => false]);

            if ($appliedOffer) {
                $appliedOffer->recordUsage($user->id, 'unlock', $room->id, $unlockFee, $discountAmount);
            }

            DB::commit();

            return $this->sendSuccess([
                'amount'            => $finalUnlockFee,
                'original_amount'   => $unlockFee,
                'discount_amount'   => $discountAmount,
                'payment_record_id' => $payment->id,
                'reference_id'      => $room->id,
                'type'              => 'unlock',
            ], 'Payment required to unlock contact');

        } catch (\Exception $e) {
            DB::rollBack();
            return $this->sendError($this->safeErrorMessage($e, 'Unable to unlock contact. Please try again.'), [], 500);
        }
    }
}

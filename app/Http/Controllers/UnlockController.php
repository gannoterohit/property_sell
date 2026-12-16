<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use App\Models\Room;
use App\Services\ContactUnlockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UnlockController extends Controller
{
    public const SAFETY_DISCLAIMER = ContactUnlockService::SAFETY_DISCLAIMER;

    public function index()
    {
        $unlocks = Enquiry::where('user_id', Auth::id())
            ->where('unlocked', true)
            ->whereNotNull('unlocked_at')
            ->whereHas('room', function ($query) {
                // FIX BUG-UX-01 & BUG-DATA-01: Include withTrashed() so paid unlocks remain accessible
                // even if the property is soft-deleted, rented, booked, sold, or paused.
                $query->withTrashed()->where(function ($rq) {
                    $rq->whereHas('owner', function ($oq) {
                        $oq->whereNotNull('phone')->where('phone', '!=', '')
                           ->orWhere(function ($eq) { $eq->whereNotNull('email')->where('email', '!=', ''); });
                    })->orWhereHas('broker', function ($bq) {
                        $bq->whereNotNull('phone')->where('phone', '!=', '')
                           ->orWhere(function ($eq) { $eq->whereNotNull('email')->where('email', '!=', ''); });
                    });
                });
            })
            ->with(['room' => fn ($q) => $q->withTrashed()->with(['owner', 'broker']), 'payment'])
            ->latest('unlocked_at')
            ->paginate(12);

        return view('account.unlocked-contacts', compact('unlocks'));
    }

    public function unlock(Request $request, Room $room, ContactUnlockService $unlockService)
    {
        if (!\App\Models\Setting::isContactUnlockEnabled()) {
            return response()->json(['success' => false, 'message' => 'Contact unlock is currently disabled.'], 503);
        }

        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Please login to unlock contact details'
            ], 401);
        }

        $result = $unlockService->processUnlock(
            Auth::user(),
            $room,
            $request->input('payment_method'),
            $request->input('coupon_code')
        );

        $payload = array_merge([
            'success' => $result['success'],
            'message' => $result['message'],
        ], $result['data']);

        return response()->json($payload, $result['code']);
    }
}

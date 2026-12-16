<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseApiController;
use App\Models\Room;
use App\Services\ContactUnlockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApiUnlockController extends BaseApiController
{
    public const SAFETY_DISCLAIMER = ContactUnlockService::SAFETY_DISCLAIMER;

    /**
     * Unlock room contact details
     */
    public function unlock(Request $request, $id, ContactUnlockService $unlockService)
    {
        if (!\App\Models\Setting::isContactUnlockEnabled()) {
            return $this->sendError('Contact unlock is currently disabled.', [], 503);
        }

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
            return $this->sendError('Room not found', [], 404);
        }

        $result = $unlockService->processUnlock(
            Auth::user(),
            $room,
            $request->input('payment_method'),
            $request->input('coupon_code')
        );

        if (!$result['success']) {
            return $this->sendError($result['message'], [], $result['code']);
        }

        return $this->sendSuccess($result['data'], $result['message']);
    }
}

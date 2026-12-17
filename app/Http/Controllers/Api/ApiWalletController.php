<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApiWalletController extends BaseApiController
{
    /**
     * Get wallet balance and transaction history
     */
    public function index(Request $request)
    {
        if (!\App\Models\Setting::isEnabled('wallet_enabled', true)) {
            return $this->sendError('Wallet system is currently inactive.', [], 403);
        }

        $user = Auth::user();
        $transactions = \App\Models\Payment::where('user_id', $user->id)
            ->latest()
            ->paginate(max(1, min(50, $request->integer('limit', 15))));

        return $this->sendSuccess([
            'balance' => (float) ($user->wallet_balance ?? 0),
            'transactions' => $transactions
        ]);
    }
}

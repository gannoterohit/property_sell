<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WalletController extends Controller
{
    public function index()
    {
        if (!\App\Models\Setting::isEnabled('wallet_enabled', true)) {
            return redirect()->route('home')->with('error', 'Wallet system is currently inactive.');
        }
        $user=Auth::user();
        return view('account.wallet',compact('user'));
    }
    
    public function convertPoints(Request $request)
    {
        if (!\App\Models\Setting::isEnabled('wallet_enabled', true)) {
            return back()->with('error', 'Wallet system is currently inactive.');
        }

        $validated = $request->validate([
            'points' => 'required|integer|min:100',
        ]);

        $amount = ($validated['points'] / 100) * 1;

        DB::beginTransaction();
        try {
            $user = \App\Models\User::whereKey(Auth::id())->lockForUpdate()->firstOrFail();
            if (($user->wallet ?? 0) < $validated['points']) {
                DB::rollBack();
                return back()->with('error', 'Insufficient reward points to convert.');
            }
            $user->decrement('wallet', $validated['points']);
            $user->increment('wallet_balance', $amount);

            DB::commit();

            return back()->with('success', "Successfully converted {$validated['points']} points to ₹" . number_format($amount, 2) . " wallet balance!");
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Unable to convert points. Please try again.');
        }
    }
}

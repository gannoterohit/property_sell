<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;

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
}

<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\ReferralReward;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReferralController extends Controller
{
    public function track(Request $request, $code)
    {
        if (!\App\Models\Setting::isEnabled('referral_enabled', true)) {
            session()->forget('referral_code');
            return redirect()->route('home')->with('error', 'Referral program is currently inactive.');
        }

        // Store the referral code in the session for 30 days
        session(['referral_code' => $code]);

        $joinerReward = ReferralReward::forNewUser();
        $unlockLabel = $joinerReward === 1 ? 'unlock' : 'unlocks';
        $message = $joinerReward > 0
            ? "Welcome! Register with this referral to get {$joinerReward} free contact {$unlockLabel}."
            : 'Welcome! You have been referred by a friend.';

        return redirect()->route('home')->with('info', $message);
    }

    /**
     * Display the referral dashboard for the user.
     */
    public function index()
    {
        if (!\App\Models\Setting::isEnabled('referral_enabled', true)) {
            return redirect()->route('home')->with('error', 'Referral program is currently inactive.');
        }

        $user = Auth::user();
        
        // Ensure user has a referral code for link generation
        if (!$user->referral_code) {
            $user->referral_code = \App\Models\User::generateUniqueReferralCode();
            $user->save();
        }

        $referrals = User::where('referred_by_id', $user->id)->latest()->get();
        $referralLink = route('referral.track', ['code' => $user->referral_code]);
        $referrerRewardUnlocks = ReferralReward::forReferrer();
        $joinerRewardUnlocks = ReferralReward::forNewUser();

        return view('account.referral', compact(
            'user',
            'referrals',
            'referralLink',
            'referrerRewardUnlocks',
            'joinerRewardUnlocks'
        ));
    }
}

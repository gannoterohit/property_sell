<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Room;
use App\Models\Setting;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentInvoiceController extends Controller
{
    /**
     * Display a professional, printable Tax Invoice & Receipt for a payment.
     */
    public function show(Request $request, Payment $payment)
    {
        $user = Auth::user();

        // Authorization: Admin can view any invoice, members can only view their own
        if ($user->role !== 'admin' && $payment->user_id !== $user->id) {
            abort(403, 'Unauthorized access to this invoice.');
        }

        $payment->load('user');

        // Resolve item details
        $itemTitle = match ($payment->type) {
            'unlock' => 'Direct Contact Unlock',
            'featured', 'broker_featured' => 'Featured Property Spotlight',
            'listing', 'broker_listing' => 'Property Listing Publication Fee',
            'subscription' => 'Marketplace Subscription Package',
            default => 'Platform Service',
        };

        $itemDescription = '';
        if (in_array($payment->type, ['unlock', 'featured', 'broker_featured', 'listing', 'broker_listing'], true) && $payment->reference_id) {
            $room = Room::withTrashed()->find($payment->reference_id);
            if ($room) {
                $itemDescription = "Property: {$room->title} ({$room->city}) • ID #{$room->id}";
            }
        } elseif ($payment->type === 'subscription' && $payment->reference_id) {
            $subscription = Subscription::with('plan')->find($payment->reference_id);
            if ($subscription && $subscription->plan) {
                $itemDescription = "Plan: {$subscription->plan->name} ({$subscription->plan->duration_days} days)";
            }
        }

        if (empty($itemDescription)) {
            $itemDescription = "Transaction Ref: " . ($payment->transaction_id ?: 'TXN-' . $payment->id);
        }

        $invoiceNumber = 'INV-' . $payment->created_at->format('Ym') . '-' . str_pad((string) $payment->id, 5, '0', STR_PAD_LEFT);

        $company = [
            'name' => Setting::get('website_name', config('app.name', 'ApnaNest')),
            'address' => Setting::get('contact_address', 'Corporate Business Hub, India'),
            'phone' => Setting::get('contact_phone', config('app.support_phone', '+91 98765 43210')),
            'email' => Setting::get('contact_email', config('mail.from.address', 'support@apnanest.com')),
            'gstin' => Setting::get('company_gstin', '23AAAAA0000A1Z5'),
            'pan' => Setting::get('company_pan', 'AAAAA0000A'),
        ];

        return view('account.invoice', compact('payment', 'itemTitle', 'itemDescription', 'invoiceNumber', 'company'));
    }
}

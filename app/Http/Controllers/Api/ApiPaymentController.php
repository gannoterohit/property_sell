<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseApiController;
use App\Models\Payment;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Razorpay\Api\Api;
use App\Services\PaymentFulfillmentService;

class ApiPaymentController extends BaseApiController
{
    public function __construct(
        protected \App\Services\RazorpayService $razorpayService
    ) {}

    /**
     * Create Razorpay Order
     */
    public function createOrder(Request $request)
    {
        $request->validate([
            'payment_record_id' => 'required|integer|exists:payments,id',
            'idempotency_key'   => 'required|string|max:100',
        ]);

        try {
            if (!$this->razorpayService->isConfigured()) {
                return $this->sendError('Payment gateway is not configured. Please contact support.', [], 503);
            }

            $payment = Payment::whereKey($request->payment_record_id)
                ->where('user_id', Auth::id())
                ->where('status', 'pending')
                ->firstOrFail();

            $existing = Payment::where('user_id', Auth::id())
                ->where('idempotency_key', $request->idempotency_key)
                ->where('id', '<>', $payment->id)
                ->first();

            if ($existing) {
                return $this->sendError('Idempotency key has already been used.', [], 409);
            }

            if ($payment->idempotency_key === $request->idempotency_key && $payment->gateway_order_id) {
                return $this->sendSuccess([
                    'order_id'   => $payment->gateway_order_id,
                    'payment_id' => $payment->id,
                    'amount'     => $payment->amount,
                    'key'        => $this->razorpayService->getKey(),
                ], 'Order already created');
            }

            $orderData = $this->razorpayService->createOrder($payment, $request->idempotency_key);

            return $this->sendSuccess([
                'order_id'   => $orderData['order_id'],
                'payment_id' => $payment->id,
                'amount'     => $orderData['amount'],
                'key'        => $orderData['key'],
            ], 'Order created successfully');

        } catch (\Throwable $e) {
            return $this->sendError(
                config('app.debug') ? 'Failed to create order: ' . $e->getMessage() : 'Failed to create order'
            );
        }
    }

    /**
     * Verify Razorpay Payment
     */
    public function verifyPayment(Request $request)
    {
        $request->validate([
            'razorpay_order_id' => 'required',
            'razorpay_payment_id' => 'required',
            'razorpay_signature' => 'required',
            'payment_record_id' => 'required',
            'idempotency_key' => 'required|string|max:100',
        ]);

        if (!$this->razorpayService->isConfigured()) {
            return $this->sendError('Payment gateway is not configured. Please contact support.', [], 503);
        }

        $payment = Payment::where('id', $request->payment_record_id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($payment->status === 'completed') {
            return $this->sendSuccess([], 'Payment already verified');
        }

        if ($payment->status !== 'pending') {
            return $this->sendError('Payment is no longer pending', [], 409);
        }

        if ($payment->idempotency_key !== $request->idempotency_key) {
            return $this->sendError('Payment idempotency key mismatch', [], 409);
        }

        try {
            $this->razorpayService->verifyPaymentDetails(
                $payment,
                $request->razorpay_order_id,
                $request->razorpay_payment_id,
                $request->razorpay_signature
            );
        } catch (\Throwable $e) {
            return $this->sendError('Payment signature verification failed.', [], 400);
        }

        try {
            DB::transaction(function () use ($payment, $request) {
                $lockedPayment = Payment::whereKey($payment->id)->lockForUpdate()->firstOrFail();
                if ($lockedPayment->status !== 'pending') {
                    throw new \RuntimeException('Payment is no longer pending.');
                }

                $lockedPayment->update([
                    'transaction_id' => $request->razorpay_payment_id,
                ]);

                // Execute action based on type
                app(PaymentFulfillmentService::class)->fulfill($lockedPayment);
            });

            return $this->sendSuccess([], 'Payment verified successfully');

        } catch (\Exception $e) {
            return $this->sendError(
                config('app.debug') ? 'Action failed: ' . $e->getMessage() : 'Payment processing failed'
            );
        }
    }
}

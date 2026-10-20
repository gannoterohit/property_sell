<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Setting;
use Illuminate\Support\Facades\Log;
use Razorpay\Api\Api;
use RuntimeException;

class RazorpayService
{
    protected ?Api $api = null;
    protected ?string $key = null;
    protected ?string $secret = null;

    public function __construct()
    {
        $this->key = trim((string) Setting::get('razorpay_key', ''));
        $this->secret = trim((string) Setting::get('razorpay_secret', ''));

        if (!empty($this->key) && !empty($this->secret)) {
            try {
                $this->api = new Api($this->key, $this->secret);
            } catch (\Throwable $e) {
                Log::error('Razorpay initialization failed: ' . $e->getMessage());
            }
        }
    }

    /**
     * Check if Razorpay keys are configured and client is initialized.
     */
    public function isConfigured(): bool
    {
        return $this->api !== null && !empty($this->key) && !empty($this->secret);
    }

    /**
     * Get the Razorpay public key.
     */
    public function getKey(): string
    {
        return $this->key ?? '';
    }

    /**
     * Get the underlying Razorpay API client.
     */
    public function getApi(): Api
    {
        if (!$this->isConfigured()) {
            throw new RuntimeException('Razorpay keys not configured. Please add them in Business Settings.');
        }

        return $this->api;
    }

    /**
     * Create an order on Razorpay for the given payment record.
     */
    public function createOrder(Payment $payment, ?string $idempotencyKey = null): array
    {
        $api = $this->getApi();

        $amount = (float) $payment->amount;
        $amountPaise = (int) round($amount * 100);

        if ($amountPaise <= 0) {
            throw new RuntimeException('Payment amount must be greater than zero.');
        }

        if ($payment->gateway_order_id) {
            if ($idempotencyKey !== null && $payment->idempotency_key !== $idempotencyKey) {
                $payment->update(['idempotency_key' => $idempotencyKey]);
            }

            return [
                'order_id' => $payment->gateway_order_id,
                'amount'   => $amount,
                'currency' => 'INR',
                'key'      => $this->getKey(),
            ];
        }

        $order = $api->order->create([
            'receipt'         => 'payment_' . $payment->id,
            'amount'          => $amountPaise,
            'currency'        => 'INR',
            'payment_capture' => 1,
        ]);

        $updateData = ['gateway_order_id' => $order->id];
        if ($idempotencyKey !== null) {
            $updateData['idempotency_key'] = $idempotencyKey;
        }

        $payment->update($updateData);

        return [
            'order_id' => $order->id,
            'amount'   => $amount,
            'currency' => 'INR',
            'key'      => $this->getKey(),
        ];
    }

    /**
     * Verify payment signature and gateway payment details.
     */
    public function verifyPaymentDetails(Payment $payment, string $orderId, string $paymentId, string $signature): bool
    {
        $api = $this->getApi();

        if ($payment->gateway_order_id !== $orderId) {
            throw new RuntimeException('Payment order mismatch.');
        }

        $attributes = [
            'razorpay_order_id'   => $orderId,
            'razorpay_payment_id' => $paymentId,
            'razorpay_signature'  => $signature,
        ];

        $api->utility->verifyPaymentSignature($attributes);

        $gatewayPayment = $api->payment->fetch($paymentId);
        $expectedPaise = (int) round($payment->amount * 100);

        if (
            ($gatewayPayment['order_id'] ?? null) !== $payment->gateway_order_id
            || (int) ($gatewayPayment['amount'] ?? 0) !== $expectedPaise
            || ($gatewayPayment['currency'] ?? null) !== 'INR'
        ) {
            throw new RuntimeException('Gateway payment details do not match the order.');
        }

        return true;
    }
}

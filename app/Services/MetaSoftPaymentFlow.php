<?php

namespace App\Services;

use App\Models\PaymentGatewayIntent;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use RuntimeException;

class MetaSoftPaymentFlow
{
    public function start(
        string $type,
        float $amount,
        array $customer,
        array $context,
        string $description,
        string $returnRoute,
        ?string $orderId = null
    ): RedirectResponse {
        $orderId = $orderId ?: 'EXSGHS-'.strtoupper($type).'-'.bin2hex(random_bytes(10));
        $intent = PaymentGatewayIntent::create([
            'order_id' => $orderId,
            'payment_type' => $type,
            'amount' => round($amount, 2),
            'context' => $context,
            'status' => 'pending',
        ]);

        try {
            $metasoftPay = app(MetasoftPayService::class);
            $checkout = $metasoftPay->createCheckout([
                'order_id' => $orderId,
                'amount' => round($amount, 2),
                'currency' => 'BDT',
                'gateway' => Setting::get('metasoft_gateway', 'shurjopay'),
                'customer' => [
                    'name' => (string) ($customer['name'] ?? ''),
                    'email' => $customer['email'] ?? null,
                    'phone' => (string) ($customer['phone'] ?? ''),
                ],
                'description' => $description,
                'return_url' => $metasoftPay->returnUrl($returnRoute, ['order_id' => $orderId]),
            ]);

            return redirect()->away($checkout['checkout_url']);
        } catch (\Throwable $exception) {
            $intent->update(['status' => 'failed']);
            throw $exception instanceof RuntimeException
                ? $exception
                : new RuntimeException('MetaSoft Pay could not start checkout.');
        }
    }
}

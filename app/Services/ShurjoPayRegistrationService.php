<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/** Membership checkout that reads ShurjoPay credentials from Site Settings at runtime. */
class ShurjoPayRegistrationService
{
    private function baseUrl(): string
    {
        $mode = strtolower((string) Setting::get('payment_mode', 'live'));

        return $mode === 'sandbox'
            ? 'https://sandbox.shurjopayment.com/api'
            : 'https://engine.shurjopayment.com/api';
    }

    private function credentials(): array
    {
        $username = trim((string) Setting::get('payment_username', ''));
        $password = trim((string) Setting::get('payment_password', ''));
        $prefix = strtoupper(trim((string) Setting::get('payment_prefix', '')));

        if ($username === '' || $password === '') {
            throw new RuntimeException('Add your ShurjoPay merchant username and password in Admin Settings.');
        }
        if ($prefix === '' || strlen($prefix) > 5) {
            throw new RuntimeException('Enter the ShurjoPay merchant prefix (up to 5 characters) in Admin Settings.');
        }

        return [$username, $password, $prefix];
    }

    private function authenticate(): array
    {
        [$username, $password] = $this->credentials();
        $response = Http::acceptJson()->timeout(25)->post($this->baseUrl().'/get_token', [
            'username' => $username,
            'password' => $password,
        ]);
        $data = $response->json();

        if ($response->failed() || ! is_array($data) || blank($data['token'] ?? null)) {
            throw new RuntimeException($data['message'] ?? $data['sp_message'] ?? 'ShurjoPay authentication failed. Check the merchant credentials in Admin Settings.');
        }

        return $data;
    }

    public function createCheckout(array $info, ?string $returnUrl = null, ?string $cancelUrl = null): array
    {
        [, , $prefix] = $this->credentials();
        $auth = $this->authenticate();
        $phone = (string) ($info['customer_phone'] ?? '');
        $name = (string) ($info['customer_name'] ?? 'EX-SGHS Member');
        $address = (string) ($info['customer_address'] ?? 'Bangladesh');

        $payload = [
            'prefix' => $prefix,
            'token' => $auth['token'],
            'return_url' => $returnUrl ?: url('/registration/success-url'),
            'cancel_url' => $cancelUrl ?: route('payment_error_page'),
            'store_id' => $auth['store_id'] ?? '',
            'amount' => number_format((float) ($info['amount'] ?? 0), 2, '.', ''),
            'order_id' => (string) ($info['order_id'] ?? ''),
            'currency' => strtoupper((string) ($info['currency'] ?? 'BDT')),
            'customer_name' => $name,
            'customer_address' => $address,
            'customer_email' => (string) ($info['customer_email'] ?? ''),
            'customer_phone' => $phone,
            'customer_city' => (string) ($info['customer_city'] ?? 'Dhaka'),
            'customer_state' => (string) ($info['customer_state'] ?? 'Dhaka'),
            'customer_post_code' => (string) ($info['customer_postcode'] ?? '1212'),
            'customer_country' => 'Bangladesh',
            'client_ip' => request()->ip() ?: '127.0.0.1',
            'discount_amount' => number_format((float) ($info['discount_amount'] ?? 0), 2, '.', ''),
            'disc_percent' => (string) ($info['disc_percent'] ?? 0),
            'shipping_address' => $address,
            'shipping_city' => (string) ($info['customer_city'] ?? 'Dhaka'),
            'shipping_country' => 'Bangladesh',
            'received_person_name' => $name,
            'shipping_phone_number' => $phone,
            'value1' => (string) ($info['value1'] ?? $phone),
            'value2' => (string) ($info['value2'] ?? 'Membership'),
            'value3' => (string) ($info['value3'] ?? ''),
            'value4' => (string) ($info['value4'] ?? ''),
        ];

        $response = Http::asMultipart()
            ->acceptJson()
            ->withToken($auth['token'])
            ->timeout(25)
            ->post($this->baseUrl().'/secret-pay', $payload);
        $data = $response->json();
        $checkoutUrl = is_array($data) ? ($data['checkout_url'] ?? null) : null;

        if ($response->failed() || ! is_string($checkoutUrl)
            || ! filter_var($checkoutUrl, FILTER_VALIDATE_URL)
            || strtolower((string) parse_url($checkoutUrl, PHP_URL_SCHEME)) !== 'https') {
            $message = is_array($data) ? ($data['message'] ?? $data['sp_message'] ?? null) : null;
            throw new RuntimeException(is_string($message) && $message !== '' ? $message : 'ShurjoPay could not start the payment. Check the merchant prefix in Admin Settings.');
        }

        return $data;
    }

    /** Return the verification response in the format expected by the existing callback handler. */
    public function verify(string $orderId): string
    {
        $auth = $this->authenticate();
        $response = Http::asJson()
            ->acceptJson()
            ->withToken($auth['token'])
            ->timeout(25)
            ->post($this->baseUrl().'/verification', ['order_id' => $orderId]);
        $data = $response->json();

        if ($response->failed() || ! is_array($data)) {
            $message = is_array($data) ? ($data['message'] ?? $data['sp_message'] ?? null) : null;
            throw new RuntimeException(is_string($message) && $message !== '' ? $message : 'ShurjoPay payment verification failed.');
        }

        if (array_is_list($data)) {
            $data = $data[0] ?? [];
        }
        if (! is_array($data)) {
            throw new RuntimeException('ShurjoPay returned an invalid verification response.');
        }

        $data['order_id'] = $data['order_id'] ?? $orderId;
        $data['customer_order_id'] = $data['customer_order_id'] ?? $orderId;
        $data['sp_massage'] = (string) ($data['sp_code'] ?? '') === '1000'
            ? 'Success'
            : ($data['sp_massage'] ?? $data['sp_message'] ?? 'Failed');

        return json_encode([$data], JSON_THROW_ON_ERROR);
    }
}

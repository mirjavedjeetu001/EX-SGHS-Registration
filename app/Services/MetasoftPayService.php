<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class MetasoftPayService
{
    private const REGISTERED_MERCHANT_HOST = 'https://ex-students-sghs.org';

    private function baseUrl(): string
    {
        return rtrim((string) Setting::get('metasoft_api_base_url', 'https://pay.metasoftinfo.com/api/v1'), '/').'/';
    }

    private function apiKey(): string
    {
        $stored = (string) Setting::get('metasoft_api_key_encrypted', '');
        if ($stored === '') {
            throw new RuntimeException('MetaSoft Pay API key is not configured.');
        }

        try {
            return Crypt::decryptString($stored);
        } catch (\Throwable $exception) {
            // Permit keys saved before encryption was enabled, then encrypt on next save.
            return $stored;
        }
    }

    private function request()
    {
        return Http::acceptJson()
            ->asJson()
            ->withToken($this->apiKey())
            ->timeout(25)
            ->baseUrl($this->baseUrl());
    }

    public function profile(): array
    {
        $response = $this->request()->get('profile');
        $data = $response->json();
        if (! $response->successful() || ! is_array($data) || blank($data['public_id'] ?? null)) {
            $message = is_array($data) && is_string($data['message'] ?? null) ? ': '.$data['message'] : '.';
            throw new RuntimeException('MetaSoft Pay API key check failed (HTTP '.$response->status().')'.$message);
        }

        return $data;
    }

    /** Build a callback URL on the exact host registered for this MetaSoft merchant. */
    public function returnUrl(string $routeName, array $parameters = []): string
    {
        $path = route($routeName, $parameters, false);

        return self::REGISTERED_MERCHANT_HOST.'/'.ltrim($path, '/');
    }

    public function createCheckout(array $payload): array
    {
        $profile = $this->profile();
        $gateway = (string) ($payload['gateway'] ?? '');
        if (! in_array($gateway, $profile['enabled_gateways'] ?? [], true)) {
            throw new RuntimeException('MetaSoft Pay has not enabled the selected provider for this merchant account.');
        }

        $response = $this->request()->post('payments', $payload);
        if (! $response->successful()) {
            $data = $response->json();
            $message = is_array($data) && is_string($data['message'] ?? null) ? ': '.$data['message'] : '.';
            throw new RuntimeException('MetaSoft Pay rejected checkout (HTTP '.$response->status().')'.$message);
        }

        $data = $response->json();
        $checkoutUrl = $data['checkout_url'] ?? null;
        if (! is_array($data) || ! is_string($checkoutUrl)
            || ! filter_var($checkoutUrl, FILTER_VALIDATE_URL)
            || strtolower((string) parse_url($checkoutUrl, PHP_URL_SCHEME)) !== 'https') {
            throw new RuntimeException('MetaSoft Pay returned an invalid checkout URL.');
        }

        return $data;
    }

    public function getPayment(string $orderId): array
    {
        $response = $this->request()->get('payments/'.rawurlencode($orderId));
        if (! $response->successful()) {
            throw new RuntimeException('MetaSoft Pay payment status could not be verified (HTTP '.$response->status().').');
        }

        $data = $response->json();
        if (! is_array($data)) {
            throw new RuntimeException('MetaSoft Pay returned an invalid payment status response.');
        }

        return $data;
    }
}

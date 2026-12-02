<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class MetasoftPayService
{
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

    public function createCheckout(array $payload): array
    {
        $response = $this->request()->post('payments', $payload);
        if (! $response->successful()) {
            throw new RuntimeException('MetaSoft Pay could not start checkout (HTTP '.$response->status().').');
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

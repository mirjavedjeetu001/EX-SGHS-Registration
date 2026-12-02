<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Http;

class SmsGatewayService
{
    public function send(string $phone, string $message): array
    {
        if (! Setting::get('sms_enabled', false) || blank(Setting::get('sms_api_key', ''))) {
            return ['success' => false, 'message' => 'SMS gateway is not enabled or configured.'];
        }

        $apiKey = (string) Setting::get('sms_api_key', '');
        $senderId = (string) Setting::get('sms_sender_id', '');
        $provider = (string) Setting::get('sms_provider', 'bulksmsbd');
        $phone = preg_replace('/\D+/', '', $phone);
        if (strlen($phone) === 11 && str_starts_with($phone, '01')) {
            $phone = '88'.$phone;
        }

        try {
            $response = match ($provider) {
                'bulksmsbd' => Http::asForm()->timeout(5)->post('https://bulksmsbd.net/api/smsapi', [
                    'api_key' => $apiKey, 'senderid' => $senderId, 'number' => $phone, 'message' => $message, 'type' => 'text',
                ]),
                'smsq' => Http::asJson()->timeout(5)->post('https://api.smsq.global/api/v2/SendSMS', [
                    'SenderId' => $senderId, 'ApiKey' => $apiKey, 'MobileNumbers' => $phone,
                    'Message' => $message, 'Is_Unicode' => false, 'Is_Flash' => false,
                ]),
                'greenweb' => Http::asForm()->timeout(5)->post('http://api.greenweb.com.bd/api.php', [
                    'token' => $apiKey, 'to' => $phone, 'message' => $message,
                ]),
                'elitbuzz' => Http::asForm()->timeout(5)->post('https://msg.elitbuzz-bd.com/smsapi', [
                    'api_key' => $apiKey, 'contacts' => $phone, 'senderid' => $senderId, 'msg' => $message, 'type' => 'text',
                ]),
                'ssl' => Http::asForm()->timeout(5)->post('https://sms.sslwireless.com/pushapi/dynamic/server.php', [
                    'user' => $senderId, 'pass' => $apiKey, 'msisdn' => $phone, 'sms' => $message,
                    'sid' => $senderId, 'csmsid' => uniqid('idcard-', true),
                ]),
                default => null,
            };

            if (! $response) {
                return ['success' => false, 'message' => 'Unknown SMS provider.'];
            }

            return [
                'success' => $response->successful(),
                'message' => $response->successful() ? 'SMS accepted by provider.' : 'SMS provider returned HTTP '.$response->status().'.',
                'response' => mb_substr($response->body(), 0, 500),
            ];
        } catch (\Throwable $exception) {
            return ['success' => false, 'message' => $exception->getMessage()];
        }
    }
}

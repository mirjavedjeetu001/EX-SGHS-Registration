<?php

namespace App\Services;

use App\Models\FcmToken;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FcmService
{
    private $projectId;
    private $serviceAccountJson;

    public function __construct()
    {
        $this->projectId = config('services.fcm.project_id', env('FCM_PROJECT_ID'));
        $this->serviceAccountJson = config('services.fcm.service_account', env('FCM_SERVICE_ACCOUNT_JSON'));
    }

    public function send($token, $title, $body, $data = [])
    {
        if (!$this->projectId || !$this->serviceAccountJson) {
            Log::info('FCM not configured, skipping notification');
            return false;
        }

        $accessToken = $this->getAccessToken();
        if (!$accessToken) {
            Log::error('FCM: Failed to get access token');
            return false;
        }

        try {
            $url = "https://fcm.googleapis.com/v1/projects/{$this->projectId}/messages:send";

            $payload = [
                'message' => [
                    'token' => $token,
                    'notification' => [
                        'title' => $title,
                        'body' => $body,
                    ],
                    'data' => array_map('strval', $data),
                    'android' => [
                        'priority' => 'high',
                        'notification' => [
                            'channel_id' => 'exsghs_notifications',
                            'sound' => 'default',
                        ],
                    ],
                    'apns' => [
                        'payload' => [
                            'aps' => [
                                'sound' => 'default',
                                'badge' => 1,
                            ],
                        ],
                    ],
                ],
            ];

            $response = Http::withToken($accessToken)->post($url, $payload);

            if ($response->successful()) {
                return true;
            }

            $errorBody = $response->body();

            if (str_contains($errorBody, 'UNREGISTERED') || str_contains($errorBody, 'INVALID_ARGUMENT')) {
                FcmToken::where('token', $token)->delete();
                Log::info("FCM: Deleted invalid token");
            }

            Log::error("FCM send failed: {$errorBody}");
            return false;
        } catch (\Exception $e) {
            Log::error("FCM exception: {$e->getMessage()}");
            return false;
        }
    }

    public function sendToUser($studentId, $title, $body, $data = [])
    {
        $tokens = FcmToken::where('student_id', $studentId)->pluck('token');
        $sent = 0;

        foreach ($tokens as $token) {
            if ($this->send($token, $title, $body, $data)) {
                $sent++;
            }
        }

        return $sent > 0;
    }

    private function getAccessToken()
    {
        try {
            $credentials = json_decode($this->serviceAccountJson, true);
            if (!$credentials || !isset($credentials['private_key'])) {
                Log::error('FCM: Invalid service account JSON');
                return null;
            }

            $now = time();
            $header = ['alg' => 'RS256', 'typ' => 'JWT'];
            $payload = [
                'iss' => $credentials['client_email'],
                'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
                'aud' => 'https://oauth2.googleapis.com/token',
                'exp' => $now + 3600,
                'iat' => $now,
            ];

            $base64UrlHeader = $this->base64UrlEncode(json_encode($header));
            $base64UrlPayload = $this->base64UrlEncode(json_encode($payload));
            $signatureInput = $base64UrlHeader . '.' . $base64UrlPayload;

            openssl_sign($signatureInput, $signature, $credentials['private_key'], 'sha256WithRSAEncryption');
            $base64UrlSignature = $this->base64UrlEncode($signature);

            $jwt = $signatureInput . '.' . $base64UrlSignature;

            $response = Http::asForm()->post('https://oauth2.googleapis.com/token', [
                'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                'assertion' => $jwt,
            ]);

            if ($response->successful()) {
                return $response->json('access_token');
            }

            Log::error('FCM: Token exchange failed: ' . $response->body());
            return null;
        } catch (\Exception $e) {
            Log::error("FCM: Access token exception: {$e->getMessage()}");
            return null;
        }
    }

    private function base64UrlEncode($data)
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
}

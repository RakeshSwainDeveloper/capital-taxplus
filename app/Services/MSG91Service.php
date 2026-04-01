<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MSG91Service
{
    /**
     * Send OTP via WhatsApp using MSG91 API.
     *
     * @param string $phoneNumber 10-digit Indian mobile number
     * @param string $otp         The OTP value
     * @return bool
     * @throws \Exception
     */
    public static function sendWhatsAppOtp(string $phoneNumber, string $otp): bool
    {
        $authKey          = config('services.msg91.auth_key');
        $integratedNumber = config('services.msg91.integrated_number');
        $templateName     = config('services.msg91.template_name');
        $templateNamespace= config('services.msg91.template_namespace');
        $templateLanguage = config('services.msg91.template_language', 'en');

        if (empty($authKey) || empty($integratedNumber) || empty($templateName) || empty($templateNamespace)) {
            Log::error('MSG91 WhatsApp OTP: Missing configuration. Check MSG91_* env variables.');
            throw new \Exception('WhatsApp OTP service is not configured.');
        }

        // Ensure the phone number has country code prefix (91 for India)
        $fullNumber = '91' . ltrim($phoneNumber, '0');

        $payload = [
            'integrated_number' => $integratedNumber,
            'content_type'      => 'template',
            'payload'           => [
                'messaging_product' => 'whatsapp',
                'type'              => 'template',
                'template'          => [
                    'name'      => $templateName,
                    'language'  => [
                        'code'   => $templateLanguage,
                        'policy' => 'deterministic',
                    ],
                    'namespace' => $templateNamespace,
                    'to_and_components' => [
                        [
                            'to' => [$fullNumber],
                            'components' => [
                                'body_1' => [
                                    'type'  => 'text',
                                    'value' => $otp,
                                ],
                                'button_1' => [
                                    'subtype' => 'url',
                                    'type'    => 'text',
                                    'value'   => $otp,
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ];

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
            'authkey'      => $authKey,
        ])->post('https://api.msg91.com/api/v5/whatsapp/whatsapp-outbound-message/bulk/', $payload);

        if ($response->successful()) {
            Log::info('MSG91 WhatsApp OTP sent successfully to ' . $fullNumber);
            return true;
        }

        Log::error('MSG91 WhatsApp OTP failed', [
            'status' => $response->status(),
            'body'   => $response->body(),
            'phone'  => $fullNumber,
        ]);

        throw new \Exception('Failed to send WhatsApp OTP. Please try again.');
    }
}

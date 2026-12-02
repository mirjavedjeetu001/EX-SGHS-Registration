<?php

namespace App\Services;

use App\Models\Setting;

class PaymentGatewaySelector
{
    /** Return the preferred enabled gateway, falling back to the only enabled one. */
    public function current(): ?string
    {
        $enabled = [
            'shurjopay' => (bool) Setting::get('payment_enabled', true),
            'metasoft' => (bool) Setting::get('metasoft_enabled', false),
        ];
        $preferred = (string) Setting::get('registration_payment_gateway', 'shurjopay');

        if (($enabled[$preferred] ?? false) === true) {
            return $preferred;
        }

        if ($enabled['metasoft']) {
            return 'metasoft';
        }

        if ($enabled['shurjopay']) {
            return 'shurjopay';
        }

        return null;
    }
}

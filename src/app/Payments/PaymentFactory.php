<?php

namespace App\Payments;

use App\Enums\PaymentMethod;
use App\Payments\Contracts\PaymentMethodInterface;
use App\Payments\Methods\CardPayment;
use App\Payments\Methods\CryptoPayment;
use Exception;

class PaymentFactory
{
    /**
     * @throws Exception
     */
    public static function build(PaymentMethod $method): PaymentMethodInterface
    {
        return match ($method) {
            PaymentMethod::CARD => new CardPayment(),
            PaymentMethod::CRYPTO => new CryptoPayment(),
        };
    }
}

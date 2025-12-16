<?php

namespace App\Payments\Contracts;

use App\Models\Payment;

interface PaymentMethodInterface
{
    public function process(Payment $payment): void;
}

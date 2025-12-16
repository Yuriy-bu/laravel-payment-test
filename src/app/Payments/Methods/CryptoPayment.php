<?php

namespace App\Payments\Methods;

use App\Models\Payment;
use App\Payments\Contracts\PaymentMethodInterface;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;

class CryptoPayment implements PaymentMethodInterface
{
    public function process(Payment $payment): void
    {
        Log::info("Processing crypto payment", ['uid' => $payment->user_id]);

        $payment->status = 'processing';
        $payment->save();

        Event::dispatch('payment.crypto', ['uid' => $payment->user_id]);
    }
}

<?php

namespace App\Payments\Methods;

use App\Models\Payment;
use App\Payments\Contracts\PaymentMethodInterface;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CardPayment implements PaymentMethodInterface
{
    public function process(Payment $payment): void
    {
        Log::info("Processing card payment", ['uid' => $payment->user_id]);

        $response = Http::get("https://example.com/pay", [
            'uid' => $payment->user_id,
            'sum' => $payment->amount,
        ]);

        $payment->status = $response->body() === 'OK'
            ? 'success'
            : 'fail';

        $payment->save();

        Event::dispatch('payment.card', ['uid' => $payment->user_id]);
    }
}

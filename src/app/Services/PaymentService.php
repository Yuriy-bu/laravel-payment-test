<?php

namespace App\Services;

use App\Enums\PaymentMethod;
use App\Models\Payment;
use App\Payments\PaymentFactory;
use DomainException;
use Exception;
use Illuminate\Support\Facades\Log;

class PaymentService
{
    /**
     * @throws Exception
     */
    public function handle(int $uid, float $amount, string $method): Payment
    {
        Log::info("Start processing", compact('uid', 'method'));

        $paymentMethod = PaymentMethod::tryFrom($method);

        if (!$paymentMethod) {
            throw new DomainException('Invalid payment method');
        }

        $payment = Payment::create([
            'user_id' => $uid,
            'amount' => $amount,
            'method' => $paymentMethod->value,
            'status'  => 'pending',
        ]);

        $processor = PaymentFactory::build($paymentMethod);
        $processor->process($payment);

        return $payment;
    }
}

<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case CARD = 'card';
    case CRYPTO = 'crypto';

    public static function values(): array
    {
        return array_map(fn($method) => $method->value, self::cases());
    }
}

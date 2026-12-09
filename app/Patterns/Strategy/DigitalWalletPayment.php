<?php

namespace App\Patterns\Strategy;

class DigitalWalletPayment implements PaymentStrategyInterface
{
    public function pay(float $amount): string
    {
        return sprintf(
            'Dijital Cüzdan ile ödendi: %.2f TL (Anında bakiye onayı).',
            $amount
        );
    }

    public function getName(): string
    {
        return 'Dijital Cüzdan';
    }
}

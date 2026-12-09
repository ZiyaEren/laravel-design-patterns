<?php

namespace App\Patterns\Strategy;

class CreditCardPayment implements PaymentStrategyInterface
{
    public function pay(float $amount): string
    {
        $commission = round($amount * 0.02, 2);
        $total = $amount + $commission;

        return sprintf(
            'Kredi Kartı ile ödendi: %.2f TL (%%2 komisyon: %.2f TL, toplam: %.2f TL).',
            $amount,
            $commission,
            $total
        );
    }

    public function getName(): string
    {
        return 'Kredi Kartı';
    }
}

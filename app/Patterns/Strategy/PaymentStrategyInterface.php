<?php

namespace App\Patterns\Strategy;

interface PaymentStrategyInterface
{
    /**
     * Verilen tutar için ödemeyi gerçekleştirir ve işlem sonucunu döner.
     */
    public function pay(float $amount): string;

    /**
     * Ödeme yönteminin okunabilir adını döner.
     */
    public function getName(): string;
}

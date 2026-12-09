<?php

namespace App\Patterns\Strategy;

class BankTransferPayment implements PaymentStrategyInterface
{
    public function pay(float $amount): string
    {
        return sprintf(
            'Havale / EFT ile ödendi: %.2f TL (%%0 komisyon, IBAN referanslı onay).',
            $amount
        );
    }

    public function getName(): string
    {
        return 'Havale / EFT';
    }
}

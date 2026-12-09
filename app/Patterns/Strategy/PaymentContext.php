<?php

namespace App\Patterns\Strategy;

use InvalidArgumentException;

class PaymentContext
{
    public function __construct(
        private PaymentStrategyInterface $strategy
    ) {}

    public function setStrategy(PaymentStrategyInterface $strategy): void
    {
        $this->strategy = $strategy;
    }

    public function executePayment(float $amount): string
    {
        return $this->strategy->pay($amount);
    }

    public function getStrategyName(): string
    {
        return $this->strategy->getName();
    }

    /**
     * Seçilen ödeme yöntemi anahtarına göre uygun stratejiyle bağlam oluşturur.
     */
    public static function fromMethod(string $method): self
    {
        $strategy = match ($method) {
            'credit_card' => new CreditCardPayment(),
            'bank_transfer' => new BankTransferPayment(),
            'digital_wallet' => new DigitalWalletPayment(),
            default => throw new InvalidArgumentException("Geçersiz ödeme yöntemi: {$method}"),
        };

        return new self($strategy);
    }
}

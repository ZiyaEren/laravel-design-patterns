<?php

namespace App\Patterns\Comparison;

use InvalidArgumentException;

/**
 * Karşılaştırmalı kod analizi için Design Pattern kullanılmadan yazılmış ödeme servisi.
 * Tüm ödeme yöntemleri tek bir sınıf içinde if / elseif zinciriyle yönetilir.
 */
class WithoutPatternPaymentService
{
    public function process(string $method, float $amount): string
    {
        if ($method === 'credit_card') {
            $commission = round($amount * 0.02, 2);
            $total = $amount + $commission;

            return sprintf(
                'Kredi Kartı ile ödendi: %.2f TL (%%2 komisyon: %.2f TL, toplam: %.2f TL).',
                $amount,
                $commission,
                $total
            );
        } elseif ($method === 'bank_transfer') {
            return sprintf(
                'Havale / EFT ile ödendi: %.2f TL (%%0 komisyon, IBAN referanslı onay).',
                $amount
            );
        } elseif ($method === 'digital_wallet') {
            return sprintf(
                'Dijital Cüzdan ile ödendi: %.2f TL (Anında bakiye onayı).',
                $amount
            );
        } else {
            throw new InvalidArgumentException("Geçersiz ödeme yöntemi: {$method}");
        }
    }
}

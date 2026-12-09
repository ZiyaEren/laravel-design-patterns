<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Patterns\Strategy\PaymentContext;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Örnek başlangıç siparişlerini oluşturur.
     * Order::create() çağrısı OrderObserver::created() olayını tetikler ve
     * bildirim logları otomatik olarak oluşturulur.
     */
    public function run(): void
    {
        if (Order::count() > 0) {
            return;
        }

        $samples = [
            [
                'customer_name' => 'Oğuz Asil',
                'product_name' => 'Kablosuz Klavye',
                'amount' => 1250.00,
                'method' => 'credit_card',
                'notification_channel' => 'email',
            ],
            [
                'customer_name' => 'Berfin Karatoprak',
                'product_name' => '27 İnç Monitör',
                'amount' => 6400.00,
                'method' => 'bank_transfer',
                'notification_channel' => 'sms',
            ],
            [
                'customer_name' => 'İsa Tuncer',
                'product_name' => 'USB-C Çoklayıcı',
                'amount' => 780.00,
                'method' => 'digital_wallet',
                'notification_channel' => 'push',
            ],
        ];

        foreach ($samples as $item) {
            $context = PaymentContext::fromMethod($item['method']);

            Order::create([
                'customer_name' => $item['customer_name'],
                'product_name' => $item['product_name'],
                'amount' => $item['amount'],
                'payment_method' => $context->getStrategyName(),
                'notification_channel' => $item['notification_channel'],
                'payment_result' => $context->executePayment($item['amount']),
            ]);
        }
    }
}

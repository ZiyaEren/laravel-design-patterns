<?php

namespace Tests\Feature;

use App\Models\NotificationLog;
use App\Models\Order;
use App\Patterns\Comparison\WithoutPatternPaymentService;
use App\Patterns\Factory\EmailNotification;
use App\Patterns\Factory\NotificationFactory;
use App\Patterns\Factory\PushNotification;
use App\Patterns\Factory\SmsNotification;
use App\Patterns\Strategy\PaymentContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use InvalidArgumentException;
use Tests\TestCase;

class DesignPatternsTest extends TestCase
{
    use RefreshDatabase;

    public function test_strategy_pattern_executes_all_payment_methods(): void
    {
        $creditCard = PaymentContext::fromMethod('credit_card');
        $this->assertSame('Kredi Kartı', $creditCard->getStrategyName());
        $this->assertStringContainsString('1020.00 TL', $creditCard->executePayment(1000));

        $bankTransfer = PaymentContext::fromMethod('bank_transfer');
        $this->assertSame('Havale / EFT', $bankTransfer->getStrategyName());
        $this->assertStringContainsString('1000.00 TL', $bankTransfer->executePayment(1000));

        $wallet = PaymentContext::fromMethod('digital_wallet');
        $this->assertSame('Dijital Cüzdan', $wallet->getStrategyName());
        $this->assertStringContainsString('1000.00 TL', $wallet->executePayment(1000));
    }

    public function test_strategy_pattern_throws_exception_on_invalid_method(): void
    {
        $this->expectException(InvalidArgumentException::class);
        PaymentContext::fromMethod('crypto');
    }

    public function test_factory_method_creates_expected_notification_instances(): void
    {
        $factory = new NotificationFactory();

        $this->assertInstanceOf(EmailNotification::class, $factory->create('email'));
        $this->assertInstanceOf(SmsNotification::class, $factory->create('sms'));
        $this->assertInstanceOf(PushNotification::class, $factory->create('push'));
    }

    public function test_factory_method_throws_exception_on_invalid_channel(): void
    {
        $factory = new NotificationFactory();

        $this->expectException(InvalidArgumentException::class);
        $factory->create('fax');
    }

    public function test_creating_order_triggers_observer_and_logs_notification(): void
    {
        $response = $this->post(route('orders.store'), [
            'customer_name' => 'Ziya Eren Yılmaz',
            'product_name' => 'Kablosuz Fare',
            'amount' => 450,
            'payment_method' => 'credit_card',
            'notification_channel' => 'sms',
        ]);

        $response->assertRedirect(route('orders.index'));

        $this->assertDatabaseHas('orders', [
            'customer_name' => 'Ziya Eren Yılmaz',
            'product_name' => 'Kablosuz Fare',
            'payment_method' => 'Kredi Kartı',
            'notification_channel' => 'sms',
        ]);

        $order = Order::firstOrFail();
        $this->assertDatabaseHas('notification_logs', [
            'order_id' => $order->id,
            'channel' => 'SMS',
        ]);
        $this->assertCount(1, NotificationLog::all());
    }

    public function test_comparison_page_renders_and_matches_strategy_output(): void
    {
        $withoutPattern = (new WithoutPatternPaymentService())->process('credit_card', 1500);
        $withStrategy = PaymentContext::fromMethod('credit_card')->executePayment(1500);

        $this->assertSame($withoutPattern, $withStrategy);

        $response = $this->get(route('comparison.index', [
            'method' => 'credit_card',
            'amount' => 1500,
        ]));

        $response->assertStatus(200);
        $response->assertSee('Desensiz Çözüm');
        $response->assertSee('Strategy Pattern Çözümü');
    }
}

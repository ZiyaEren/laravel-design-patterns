<?php

namespace App\Http\Controllers;

use App\Models\NotificationLog;
use App\Models\Order;
use App\Patterns\Comparison\WithoutPatternPaymentService;
use App\Patterns\Strategy\PaymentContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = Order::with('notificationLogs')->latest()->get();
        $logs = NotificationLog::with('order')->latest()->get();

        return view('orders.index', compact('orders', 'logs'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:100'],
            'product_name' => ['required', 'string', 'max:120'],
            'amount' => ['required', 'numeric', 'min:1'],
            'payment_method' => ['required', 'in:credit_card,bank_transfer,digital_wallet'],
            'notification_channel' => ['required', 'in:email,sms,push'],
        ]);

        // 1. Strategy Pattern ile seçilen ödeme yöntemini çalıştır
        $paymentContext = PaymentContext::fromMethod($validated['payment_method']);
        $paymentResult = $paymentContext->executePayment((float) $validated['amount']);

        // 2. Siparişi kaydet -> OrderObserver::created() otomatik olarak
        //    Factory Method Pattern ile bildirim nesnesini üretip loglar.
        $order = Order::create([
            'customer_name' => $validated['customer_name'],
            'product_name' => $validated['product_name'],
            'amount' => $validated['amount'],
            'payment_method' => $paymentContext->getStrategyName(),
            'notification_channel' => $validated['notification_channel'],
            'payment_result' => $paymentResult,
        ]);

        return redirect()
            ->route('orders.index')
            ->with('status', "Sipariş #{$order->id} oluşturuldu. Ödeme: {$paymentResult}");
    }

    public function comparison(Request $request): View
    {
        $method = $request->query('method', 'credit_card');
        if (! in_array($method, ['credit_card', 'bank_transfer', 'digital_wallet'], true)) {
            $method = 'credit_card';
        }

        $amount = max(1, (float) $request->query('amount', 1500));

        // Çözüm 1: Design Pattern kullanılmadan (if/elseif)
        $withoutPatternService = new WithoutPatternPaymentService();
        $withoutPatternResult = $withoutPatternService->process($method, $amount);

        // Çözüm 2: Strategy Pattern kullanılarak
        $strategyContext = PaymentContext::fromMethod($method);
        $strategyResult = $strategyContext->executePayment($amount);

        return view('comparison.index', compact(
            'method',
            'amount',
            'withoutPatternResult',
            'strategyResult'
        ));
    }
}

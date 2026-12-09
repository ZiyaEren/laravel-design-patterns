<?php

namespace App\Observers;

use App\Models\NotificationLog;
use App\Models\Order;
use App\Patterns\Factory\NotificationFactory;

class OrderObserver
{
    public function __construct(
        private NotificationFactory $notificationFactory
    ) {}

    /**
     * Yeni bir sipariş oluşturulduğunda otomatik bildirim gönderir ve loglar.
     */
    public function created(Order $order): void
    {
        $notification = $this->notificationFactory->create($order->notification_channel);

        $summary = sprintf(
            '#%d numaralı "%s" siparişiniz (%s TL) alınmıştır.',
            $order->id,
            $order->product_name,
            number_format((float) $order->amount, 2, ',', '.')
        );

        $logMessage = $notification->send($order->customer_name, $summary);

        NotificationLog::create([
            'order_id' => $order->id,
            'channel' => $notification->getChannel(),
            'message' => $logMessage,
        ]);
    }
}

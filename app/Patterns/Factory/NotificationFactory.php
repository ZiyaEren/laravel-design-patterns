<?php

namespace App\Patterns\Factory;

use InvalidArgumentException;

class NotificationFactory
{
    /**
     * Kanal anahtarına göre uygun bildirim nesnesini üretir.
     */
    public function create(string $channel): NotificationInterface
    {
        return match ($channel) {
            'email' => new EmailNotification(),
            'sms' => new SmsNotification(),
            'push' => new PushNotification(),
            default => throw new InvalidArgumentException("Geçersiz bildirim kanalı: {$channel}"),
        };
    }
}

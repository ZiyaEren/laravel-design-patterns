<?php

namespace App\Patterns\Factory;

class PushNotification implements NotificationInterface
{
    public function send(string $recipient, string $message): string
    {
        return sprintf('[Push Bildirim] %s cihazına anlık bildirim gönderildi: %s', $recipient, $message);
    }

    public function getChannel(): string
    {
        return 'Push';
    }
}

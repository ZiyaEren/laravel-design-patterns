<?php

namespace App\Patterns\Factory;

class SmsNotification implements NotificationInterface
{
    public function send(string $recipient, string $message): string
    {
        return sprintf('[SMS] %s alıcısına kısa mesaj gönderildi: %s', $recipient, $message);
    }

    public function getChannel(): string
    {
        return 'SMS';
    }
}

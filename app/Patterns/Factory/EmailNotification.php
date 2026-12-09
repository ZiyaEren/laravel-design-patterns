<?php

namespace App\Patterns\Factory;

class EmailNotification implements NotificationInterface
{
    public function send(string $recipient, string $message): string
    {
        return sprintf('[E-posta] %s alıcısına gönderildi: %s', $recipient, $message);
    }

    public function getChannel(): string
    {
        return 'E-posta';
    }
}

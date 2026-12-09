<?php

namespace App\Patterns\Factory;

interface NotificationInterface
{
    /**
     * Belirtilen alıcıya mesaj gönderir ve gönderim log metnini döner.
     */
    public function send(string $recipient, string $message): string;

    /**
     * Kanal adını döner.
     */
    public function getChannel(): string;
}

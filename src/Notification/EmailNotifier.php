<?php

namespace YasserElgammal\DecoratorExample\Notification;

class EmailNotifier implements Notifier
{
    public function send(string $message): void
    {
        // Fake email sending
        echo "[EMAIL] Sending: {$message}" . PHP_EOL;
    }
}

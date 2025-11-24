<?php

namespace YasserElgammal\DecoratorExample\Notification;

class SmsNotifier extends NotifierDecorator
{
    public function send(string $message): void
    {
        // 1) Do extra behavior
        echo "[SMS] Sending: {$message}" . PHP_EOL;

        // 2) Call the wrapped notifier
        parent::send($message);
    }
}

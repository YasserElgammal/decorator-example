<?php

namespace YasserElgammal\DecoratorExample\Notification;

class SlackNotifier extends NotifierDecorator
{
    public function send(string $message): void
    {
        // 1) Extra behavior
        echo "[SLACK] Sending: {$message}" . PHP_EOL;

        // 2) Delegate to wrapped notifier
        parent::send($message);
    }
}

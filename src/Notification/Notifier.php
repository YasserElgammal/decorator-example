<?php

namespace YasserElgammal\DecoratorExample\Notification;

interface Notifier
{
    public function send(string $message): void;
}

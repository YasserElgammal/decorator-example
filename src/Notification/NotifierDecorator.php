<?php

namespace YasserElgammal\DecoratorExample\Notification;

abstract class NotifierDecorator implements Notifier
{
    protected Notifier $wrapped;

    public function __construct(Notifier $wrapped)
    {
        $this->wrapped = $wrapped;
    }

    public function send(string $message): void
    {
        // Default behavior: just delegate to the wrapped object
        $this->wrapped->send($message);
    }
}

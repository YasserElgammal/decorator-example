<?php

use YasserElgammal\DecoratorExample\Notification\EmailNotifier;
use YasserElgammal\DecoratorExample\Notification\SmsNotifier;
use YasserElgammal\DecoratorExample\Notification\SlackNotifier;

require_once __DIR__ . '/vendor/autoload.php';

// Base notifier (email only)
$notifier = new EmailNotifier();

// Decorate with SMS
$notifier = new SmsNotifier($notifier);

// Decorate with Slack
$notifier = new SlackNotifier($notifier);

// Now a single ->send() call will send via Slack, SMS, and Email
$notifier->send('Hello from decorator pattern!');

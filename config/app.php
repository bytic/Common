<?php

use Nip\Framework\DefaultProviders;

return [
    'providers' => DefaultProviders::with([
        Nip\Logger\LoggerServiceProvider::class,
        Nip\Debug\DebugServiceProvider::class,
        Nip\DebugBar\DebugBarServiceProvider::class,
        ByTIC\Money\MoneyServiceProvider::class,
        ByTIC\Notifications\NotificationServiceProvider::class,
    ]),
];

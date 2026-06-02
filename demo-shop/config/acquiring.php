<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Драйвер эквайринга по умолчанию
    |--------------------------------------------------------------------------
    | 'fake' — встроенный эмулятор пакета (демо без боевых ключей).
    | Чтобы перейти на боевую интеграцию, поменяйте на 'yookassa'/'paypal'
    | и заполните секреты ниже — код магазина при этом не меняется.
    */
    'default' => env('ACQUIRING_DRIVER', 'fake'),

    /*
    |--------------------------------------------------------------------------
    | Базовый URL для отправки webhook
    |--------------------------------------------------------------------------
    | Если переменная не задана, возвращается пустая строка.
    */
    'webhook_base_url' => env('WEBHOOK_URL', ''),

    /*
    |--------------------------------------------------------------------------
    | Конфигурация драйверов (Layer 2)
    |--------------------------------------------------------------------------
    | Каждая секция превращается в объект DriverConfig внутри сервис-провайдера.
    */
    'drivers' => [
        'fake' => [
            'secret'           => env('FAKE_WEBHOOK_SECRET', 'fake_secret'),
            'base_url'         => env('FAKE_BASE_URL', 'http://localhost:8080/fake-acquirer'),
            'webhook_endpoint' => '/api/webhooks/fake',
        ],
        'yookassa' => [
            'secret'           => env('YOOKASSA_SECRET_KEY', 'test_secret'),
            'base_url'         => env('YOOKASSA_BASE_URL', 'https://api.yookassa.ru'),
            'webhook_endpoint' => '/api/webhooks/yookassa',
        ],
        'paypal' => [
            'secret'           => env('PAYPAL_WEBHOOK_SECRET', 'test_secret'),
            'base_url'         => env('PAYPAL_BASE_URL', 'https://www.sandbox.paypal.com'),
            'webhook_endpoint' => '/api/webhooks/paypal',
        ],
    ],
];

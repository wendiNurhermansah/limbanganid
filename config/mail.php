<?php

return [

    'default' => env('MAIL_MAILER', 'log'),

    'from' => [
        'address' => env('MAIL_FROM_ADDRESS', 'noreply@limbangan.id'),
        'name' => env('MAIL_FROM_NAME', 'Limbangan.id'),
    ],

    'mailers' => [
        'smtp' => [
            'transport' => 'smtp',
            'host' => env('MAIL_HOST'),
            'port' => env('MAIL_PORT'),
            'encryption' => env('MAIL_ENCRYPTION'),
            'username' => env('MAIL_USERNAME'),
            'password' => env('MAIL_PASSWORD'),
        ],

        'log' => [
            'transport' => 'log',
            'channel' => 'stack',
        ],
    ],

];

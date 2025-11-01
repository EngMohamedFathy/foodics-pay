<?php
return [
    'banks' => [
        'foodics' => [
            'parser' => \App\Parsers\FoodicsBankParser::class,
            'queue' => 'webhooks',
        ],
        'acme' => [
            'parser' => \App\Parsers\AcmeBankParser::class,
            'queue' => 'webhooks',
        ],

    ],
];

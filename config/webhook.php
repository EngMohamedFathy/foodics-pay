<?php
return [
    'banks' => [
        'foodics' => [
            'parser' => \App\Parsers\FoodicsBankParser::class,
            'queue' => 'webhooks',
        ],
    ],
];

<?php

use Dedoc\Scramble\SecurityDocumentation\MiddlewareAuthSecurityStrategy;

return [
    'api_path' => 'api/v1',

    'export_path' => 'docs/yulio-openapi.json',

    'info' => [
        'title' => 'Yulio Customer API',
        'version' => '1.0.0',
    ],

    'security_strategy' => MiddlewareAuthSecurityStrategy::class,
];

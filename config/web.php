<?php

$params = require __DIR__ . '/params.php';

return [
    'id' => 'calculator-yii2',
    'name' => 'Калькулятор',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm' => '@vendor/npm-asset',
    ],
    'components' => [
        'db' => require __DIR__ . '/db.php',
        'request' => [
            'cookieValidationKey' => 'sF6ugQqWMYrNL4Q',
            'parsers' => [
                'application/json' => \yii\web\JsonParser::class,
            ],
        ],
        'cache' => [
            'class' => \yii\caching\FileCache::class,
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => \yii\log\FileTarget::class,
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                'GET api/v2/months' => 'api/v2/months/index',
                'POST api/v2/months' => 'api/v2/months/create',
                'DELETE api/v2/months' => 'api/v2/months/delete',
                'GET api/v2/tonnages' => 'api/v2/tonnages/index',
                'POST api/v2/tonnages' => 'api/v2/tonnages/create',
                'DELETE api/v2/tonnages' => 'api/v2/tonnages/delete',
                'GET api/v2/types' => 'api/v2/types/index',
                'POST api/v2/types' => 'api/v2/types/create',
                'DELETE api/v2/types' => 'api/v2/types/delete',
                'GET api/v2/prices' => 'api/v2/prices/index',
                'POST api/v2/prices' => 'api/v2/prices/create',
                'DELETE api/v2/prices' => 'api/v2/prices/delete',
                'PATCH api/v2/prices' => 'api/v2/prices/update',
                /*
                'calculator' => 'calculator/index',
                'calculator/my-form' => 'calculator/my-form',
                */
            ],
        ],
    ],
    'params' => $params,
];

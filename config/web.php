<?php

use app\contracts\CalculatorRepositoryInterface;
use app\models\DbCalculationRepository;
use app\models\FileCalculationRepository;
use app\models\user\User;
use yii\filters\AccessControl;
use yii\rbac\DbManager;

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
    'container' => [
        'definitions' => [
            CalculatorRepositoryInterface::class => DbCalculationRepository::class,
        ]
    ],
    'components' => [
        'user' => [
            'identityClass' => User::class,
            'enableAutoLogin' => true,
            'loginUrl' => ['/user/signin'],
        ],
        'authManager' => [
            'class' => DbManager::class,
        ],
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

                // 'history' => 'history/history',
                // 'history/view/<id:\d+>' => 'history/view',
                // 'history/delete/<id:\d+>' => 'history/delete',
            ],
        ],
    ],
    'as access' => [
        'class' => AccessControl::class,
        'rules' => [
            [
                'allow' => true,
                'actions' => ['signin', 'signup', 'index', 'calculator/index'],  // Разрешаем доступ только анонимным пользователям к signin
                'roles' => ['?'],  // Для анонимных пользователей
            ],
            [
                'allow' => true,
                'roles' => ['@'],  // Для авторизованных
            ],
            [
                'allow' => false,  // Запрещаем доступ всем остальным действиям для анонимных пользователей
                'roles' => ['?'],
            ],
        ],
    ],
    'params' => $params,
];

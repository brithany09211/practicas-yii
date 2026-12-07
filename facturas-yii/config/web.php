<?php
return [
    'id' => 'facturas-yii',
    'basePath' => dirname(__DIR__),
    'aliases' => [
    '@bower' => '@vendor/bower-asset',
    '@npm'   => '@vendor/npm-asset',
    ],
    'defaultRoute' => 'factura/index',
    'components' => [
        'request' => [
            'cookieValidationKey' => 'cambia-esta-clave-local-al-usar-la-aplicacion',
        ],
        'cache' => [
            'class' => 'yii\\caching\\FileCache',
        ],
        'db' => require __DIR__ . '/db.php',
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
        ],
    ],
];

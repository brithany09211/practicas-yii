<?php
//entrada de la web: carga Composer y arranca Yii
defined('YII_DEBUG') or define('YII_DEBUG', true);
defined('YII_ENV') or define('YII_ENV', 'dev');

require dirname(__DIR__) . '/vendor/autoload.php';
require dirname(__DIR__) . '/vendor/yiisoft/yii2/Yii.php';

$config = require dirname(__DIR__) . '/config/web.php';
$applicationClass = 'yii' . chr(92) . 'web' . chr(92) . 'Application';
(new $applicationClass($config))->run();

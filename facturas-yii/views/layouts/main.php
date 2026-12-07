<?php
use yii\helpers\Html;

$this->title = $this->title ?: 'Facturas Yii';
$this->registerCssFile(Yii::$app->request->baseUrl . '/css/site.css');
?>
<?php $this->beginPage(); ?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head(); ?>
</head>
<body>
<?php $this->beginBody(); ?>
<main class="contenedor">
    <header class="cabecera">
        <div><p class="sobre-titulo">Prueba de facturas</p>
            <h1><?= Html::a('Facturas', ['/factura/index']) ?></h1></div>
    </header>
    <?php foreach (Yii::$app->session->getAllFlashes() as $mensaje): ?>
        <div class="aviso"><?= Html::encode($mensaje) ?></div>
    <?php endforeach; ?>
    <?= $content ?>
</main>
<?php $this->endBody(); ?>
</body>
</html>
<?php $this->endPage(); ?>

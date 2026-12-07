<?php
use yii\grid\GridView;
use yii\helpers\Html;

$this->title = 'Listado de facturas';
?>
<section class="panel">
    <div class="barra-acciones">
        <h2>Listado de facturas</h2>
        <?= Html::a('Nueva factura', ['create'], ['class' => 'boton boton-principal']) ?>
    </div>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'summary' => 'Facturas {begin}–{end} de {totalCount}',
        'emptyText' => 'Todavía no hay facturas.',
        'tableOptions' => ['class' => 'tabla'],
        'columns' => [
            'numero_factura',
            'cliente',
            'fecha_emision:date',
            ['attribute' => 'base_imponible', 'format' => ['decimal', 2]],
            ['attribute' => 'iva_porcentaje', 'value' => function ($model) {
                return $model->iva_porcentaje . '%';
            }],
            ['attribute' => 'total', 'format' => ['decimal', 2]],
            [
                'class' => 'yii\\grid\\ActionColumn',
                'template' => '{update} {delete}',
            ],
        ],
    ]); ?>
</section>

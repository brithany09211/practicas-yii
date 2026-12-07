<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
?>
<section class="panel">
    <?php $form = ActiveForm::begin(); ?>
    <div class="rejilla-formulario">
        <?= $form->field($model, 'numero_factura')->textInput(['maxlength' => true]) ?>
        <?= $form->field($model, 'cliente')->textInput(['maxlength' => true]) ?>
        <?= $form->field($model, 'fecha_emision')->input('date') ?>
        <?= $form->field($model, 'base_imponible')->input('number', [
            'min' => '0.01', 'step' => '0.01', 'id' => 'base-imponible',
        ]) ?>
        <?= $form->field($model, 'iva_porcentaje')->input('number', [
            'min' => '0', 'max' => '100', 'step' => '1', 'id' => 'iva-porcentaje',
        ]) ?>
        <div class="campo">
            <label for="total-calculado">Total (€)</label>
            <?= Html::textInput('total_calculado', '', [
                'id' => 'total-calculado', 'readonly' => true, 'class' => 'campo-input',
            ]) ?>
        </div>
    </div>
    <div class="pie-formulario">
        <?= Html::a('Cancelar', ['index'], ['class' => 'boton boton-secundario']) ?>
        <?= Html::submitButton('Guardar', ['class' => 'boton boton-principal']) ?>
    </div>
    <?php ActiveForm::end(); ?>
</section>
<?php
// js que actualiza el total mientras se editan los campos
$this->registerJs(<<<'JS'
(function () {
    var base = document.getElementById('base-imponible');
    var iva = document.getElementById('iva-porcentaje');
    var total = document.getElementById('total-calculado');
    if (!base || !iva || !total) return;
    function calcular() {
        var importe = parseFloat(base.value);
        var porcentaje = parseInt(iva.value, 10);
        total.value = isNaN(importe) || isNaN(porcentaje)
            ? '' : (importe * (1 + porcentaje / 100)).toFixed(2);
    }
    base.addEventListener('input', calcular);
    iva.addEventListener('input', calcular);
    calcular();
}());
JS
);
?>

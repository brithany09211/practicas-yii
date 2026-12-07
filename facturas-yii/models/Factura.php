<?php
namespace app\models;

use yii\db\ActiveRecord;

class Factura extends ActiveRecord
{
    public static function tableName()
    {
        return 'facturas';
    }

    public function rules()
    {
        return [
            [['numero_factura', 'cliente', 'fecha_emision', 'base_imponible', 'iva_porcentaje'], 'required'],
            [['fecha_emision'], 'date', 'format' => 'php:Y-m-d'],
            [['base_imponible'], 'number', 'min' => 0.01],
            [['iva_porcentaje'], 'integer', 'min' => 0, 'max' => 100],
            [['numero_factura'], 'string', 'max' => 30],
            [['cliente'], 'string', 'max' => 150],
            [['numero_factura'], 'unique'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'numero_factura' => 'Número de factura',
            'cliente' => 'Cliente',
            'fecha_emision' => 'Fecha de emisión',
            'base_imponible' => 'Base imponible (€)',
            'iva_porcentaje' => 'IVA (%)',
            'total' => 'Total (€)',
        ];
    }

    // Yii llama a beforeSave justo antes del INSERT o UPDATE
    public function beforeSave($insert)
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }

        $base = (float) $this->base_imponible;
        $iva = (int) $this->iva_porcentaje;
        $this->total = number_format($base * (1 + $iva / 100), 2, '.', '');

        return true;
    }
}

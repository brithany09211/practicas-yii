<?php
use yii\db\Migration;

class m261204_000001_create_facturas_table extends Migration
{
    public function safeUp()
    {
        $this->execute("
            CREATE TABLE `facturas` (
              `id` int(11) NOT NULL AUTO_INCREMENT,
              `numero_factura` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
              `cliente` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
              `fecha_emision` date NOT NULL,
              `base_imponible` decimal(10,2) NOT NULL,
              `iva_porcentaje` int(11) NOT NULL DEFAULT 21,
              `total` decimal(10,2) NOT NULL,
              PRIMARY KEY (`id`),
              UNIQUE KEY `numero_factura` (`numero_factura`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");
    }

    public function safeDown()
    {
        echo "m261204_000001_create_facturas_table cannot be reverted.\n";

        return false;
    }
}

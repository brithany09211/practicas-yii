# Prueba de facturas con Yii 2

Proyecto sencillo para probar la gestión de facturas con Yii 2.

## Preparación

1. En HeidiSQL crea una base vacía llamada `facturas_yii_db`.
2. Desde VS Code abre la terminal dentro de esta carpeta y ejecuta `composer install`.
3. Crea la tabla desde la migración con `php yii migrate/up` y confirma con `yes` cuando pregunte.
4. Arranca la web con `php yii serve --port=8080`.
5. Abre `http://localhost:8080/`.

Laragon debe estar abierto y MySQL iniciado. La terminal debe poder encontrar `php` y `composer`; si no, en Laragon usa **Menu > Tools > Path > Add Laragon to Path** y reinicia VS Code.

## Mapa del proyecto

- `models/Factura.php`: tabla, validaciones y cálculo del total antes de guardar.
- `controllers/FacturaController.php`: lista, crea, edita y borra; se parece al controller Yii que compartiste.
- `views/factura/`: páginas que dibujan la tabla y el formulario.
- `migrations/`: receta versionada que crea la tabla.
- `config/db.php`: conexión de este proyecto a la base de pruebas.
- `web/`: archivos públicos de la web.


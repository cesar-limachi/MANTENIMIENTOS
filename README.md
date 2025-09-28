## Resultados de pruebas

- Pruebas de integración (PASA):
  - `tests/MaintenanceAlertsTest.php`: valida alertas por fecha, kilometraje, combinadas y por intervalo de cambio de aceite.
  - `tests/OrmBasicCrudTest.php`: flujo CRUD completo de `Vehicle` y `Maintenance` usando PDO y consultas preparadas.

- Pruebas unitarias (PENDIENTE):
  - `tests/StringCalculatorTest.php`: ejemplo pedagógico de suma de cadenas. Requiere `models/StringCalculator.php`. Opciones:
    - Implementar `models/StringCalculator.php` para habilitar esta prueba.
    - O eliminar/deshabilitar el test si no aporta al dominio del sistema.

Ejecución rápida:
- Toda la suite: `vendor\bin\phpunit`
- Solo alertas: `vendor\bin\phpunit --filter MaintenanceAlertsTest`
- Solo CRUD ORM: `vendor\bin\phpunit --filter OrmBasicCrudTest`

Cobertura (opcional, con Xdebug): `vendor\bin\phpunit --coverage-text`

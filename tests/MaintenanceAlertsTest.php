<?php
use PHPUnit\Framework\TestCase;

class MaintenanceAlertsTest extends TestCase
{
    private PDO $pdo;

    protected function setUp(): void
    {
        // Obtener conexión preparada en bootstrap
        $this->pdo = $GLOBALS['__TEST_DB_PDO__'];
        $this->resetDatabase();
    }

    private function resetDatabase(): void
    {
        // Limpiar tablas en orden por FK
        $this->pdo->exec('DELETE FROM maintenances');
        $this->pdo->exec('DELETE FROM vehicles');
    }

    public function test_date_alert_within_days_ahead_is_returned_with_correct_priority(): void
    {
        $vehicle = new Vehicle();
        $veh = $vehicle->create([
            'plate' => 'TST-001',
            'brand' => 'BrandA',
            'model' => 'ModelA',
            'year' => 2022,
            'mileage' => 20000,
        ]);

        $maintenance = new Maintenance();

        // Fecha próxima dentro de 10 días -> debe entrar en alertas (<= 30) y prioridad medium (<= 15)
        $nextDate = (new DateTime('+10 days'))->format('Y-m-d');
        $created = $maintenance->create([
            'vehicle_id' => $veh['id'],
            'type' => 'Cambio aceite',
            'description' => 'Test date alert',
            'maintenance_date' => (new DateTime('-20 days'))->format('Y-m-d'),
            'mileage_at_maintenance' => 18000,
            'next_maintenance_date' => $nextDate,
            'next_maintenance_mileage' => null,
            'cost' => 50.00,
        ]);

        $alerts = $maintenance->getAlerts(30);
        $this->assertNotEmpty($alerts, 'Debe devolver al menos una alerta');

        $found = $this->findAlertById($alerts, $created['id']);
        $this->assertNotNull($found, 'La alerta del mantenimiento creado debe estar presente');
        $this->assertEquals('date', $found['alert_type']);
        $this->assertContains($found['priority'], ['medium', 'high', 'low']);
        $this->assertEquals('medium', $found['priority'], 'A 10 días debe ser prioridad medium');
    }

    public function test_mileage_alert_within_threshold_is_returned_with_correct_priority(): void
    {
        $vehicle = new Vehicle();
        $veh = $vehicle->create([
            'plate' => 'TST-002',
            'brand' => 'BrandB',
            'model' => 'ModelB',
            'year' => 2021,
            'mileage' => 49000, // Actual
        ]);

        $maintenance = new Maintenance();

        // Próximo mantenimiento por kilometraje a 500 km -> <= 1000 => alerta, y <= 500 => prioridad medium
        $created = $maintenance->create([
            'vehicle_id' => $veh['id'],
            'type' => 'Frenos',
            'description' => 'Test mileage alert',
            'maintenance_date' => (new DateTime('-40 days'))->format('Y-m-d'),
            'mileage_at_maintenance' => 44000,
            'next_maintenance_date' => null,
            'next_maintenance_mileage' => 49500, // 49500 - 49000 = 500 km restantes
            'cost' => 120.00,
        ]);

        $alerts = $maintenance->getAlerts(); // default 30 días, no importa para kilometraje
        $found = $this->findAlertById($alerts, $created['id']);
        $this->assertNotNull($found, 'La alerta por kilometraje debe estar presente');
        $this->assertEquals('mileage', $found['alert_type']);
        $this->assertEquals('medium', $found['priority']);
    }

    public function test_both_date_and_mileage_alerts_sets_type_both_and_high_priority_when_close(): void
    {
        $vehicle = new Vehicle();
        $veh = $vehicle->create([
            'plate' => 'TST-003',
            'brand' => 'BrandC',
            'model' => 'ModelC',
            'year' => 2020,
            'mileage' => 99800,
        ]);

        $maintenance = new Maintenance();

        // Fecha en 5 días (<=7 => high) y kilometraje a 150 (<=200 => high)
        $created = $maintenance->create([
            'vehicle_id' => $veh['id'],
            'type' => 'General',
            'description' => 'Test both alerts',
            'maintenance_date' => (new DateTime('-90 days'))->format('Y-m-d'),
            'mileage_at_maintenance' => 90000,
            'next_maintenance_date' => (new DateTime('+5 days'))->format('Y-m-d'),
            'next_maintenance_mileage' => 99950,
            'cost' => 200.00,
        ]);

        $alerts = $maintenance->getAlerts(30);
        $found = $this->findAlertById($alerts, $created['id']);
        $this->assertNotNull($found);
        $this->assertEquals('both', $found['alert_type']);
        $this->assertEquals('high', $found['priority']);
    }

    public function test_no_alert_when_outside_thresholds(): void
    {
        $vehicle = new Vehicle();
        $veh = $vehicle->create([
            'plate' => 'TST-004',
            'brand' => 'BrandD',
            'model' => 'ModelD',
            'year' => 2019,
            'mileage' => 30000,
        ]);

        $maintenance = new Maintenance();

        // Fecha en 60 días y kilometraje a 5000 -> no debería generar alerta
        $maintenance->create([
            'vehicle_id' => $veh['id'],
            'type' => 'Batería',
            'description' => 'No alert',
            'maintenance_date' => (new DateTime('-10 days'))->format('Y-m-d'),
            'mileage_at_maintenance' => 29000,
            'next_maintenance_date' => (new DateTime('+60 days'))->format('Y-m-d'),
            'next_maintenance_mileage' => 35000,
            'cost' => 80.00,
        ]);

        $alerts = $maintenance->getAlerts(30);
        // No debe incluir el mantenimiento creado
        $foundAny = false;
        foreach ($alerts as $a) {
            if ($a['plate'] === 'TST-004') {
                $foundAny = true;
                break;
            }
        }
        $this->assertFalse($foundAny, 'No debería haber alertas para este vehículo');
    }

    private function findAlertById(array $alerts, int $id): ?array
    {
        foreach ($alerts as $a) {
            if ((int)$a['id'] === (int)$id) {
                return $a;
            }
        }
        return null;
    }

    public function test_oil_change_alert_is_generated_by_mileage_interval(): void
    {
        $vehicleModel = new Vehicle();
        $vehicle = $vehicleModel->create([
            'plate' => 'TST-005',
            'brand' => 'BrandE',
            'model' => 'ModelE',
            'year' => 2023,
            'mileage' => 14900, // Kilometraje actual, a 100km del próximo cambio
        ]);

        $maintenanceModel = new Maintenance();
        $lastMaintenance = $maintenanceModel->create([
            'vehicle_id' => $vehicle['id'],
            'type' => 'Cambio aceite',
            'description' => 'Último cambio de aceite registrado',
            'maintenance_date' => (new DateTime('-6 months'))->format('Y-m-d'),
            'mileage_at_maintenance' => 10000, // Se hizo a los 10,000 km
            'next_maintenance_date' => null,
            'next_maintenance_mileage' => null, // No hay un kilometraje específico, la alerta es por intervalo
            'cost' => 50.00,
        ]);

        // Acción: Obtener las alertas del sistema
        $alerts = $maintenanceModel->getAlerts();

        // Aserto: Verificar que se generó una alerta para el cambio de aceite
        $foundAlert = null;
        foreach ($alerts as $alert) {
            // Buscamos una alerta generada para nuestro vehículo que sea del tipo 'Cambio aceite'
            if ($alert['vehicle_id'] === $vehicle['id'] && $alert['type'] === 'Cambio aceite') {
                $foundAlert = $alert;
                break;
            }
        }

        $this->assertNotNull($foundAlert, 'Debe generarse una alerta de cambio de aceite por intervalo de kilometraje.');
        
        // Opcional: refinar la alerta que se espera
        // $this->assertEquals('mileage_interval', $foundAlert['alert_type']);
        // $this->assertEquals('high', $foundAlert['priority']);
    }
}

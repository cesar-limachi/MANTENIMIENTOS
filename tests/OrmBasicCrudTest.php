<?php
use PHPUnit\Framework\TestCase;

class OrmBasicCrudTest extends TestCase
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

    public function test_basic_crud_vehicle_and_maintenance(): void
    {
        // Arrange: crear vehículo
        $vehicleModel = new Vehicle();
        $veh = $vehicleModel->create([
            'plate' => 'ORM-001',
            'brand' => 'TestBrand',
            'model' => 'TestModel',
            'year' => 2024,
            'mileage' => 1000,
        ]);
        $this->assertNotEmpty($veh['id']);

        // Read: obtener por ID
        $fetched = $vehicleModel->getById($veh['id']);
        $this->assertEquals('ORM-001', $fetched['plate']);

        // Update: cambiar kilometraje
        $updated = $vehicleModel->update($veh['id'], ['mileage' => 1500]);
        $this->assertEquals(1500, (int)$updated['mileage']);

        // Create: registrar mantenimiento
        $maintModel = new Maintenance();
        $createdMaint = $maintModel->create([
            'vehicle_id' => $veh['id'],
            'type' => 'Cambio aceite',
            'description' => 'ORM test',
            'maintenance_date' => (new DateTime('-1 day'))->format('Y-m-d'),
            'mileage_at_maintenance' => 1400,
            'next_maintenance_date' => (new DateTime('+30 days'))->format('Y-m-d'),
            'next_maintenance_mileage' => 6400,
            'cost' => 99.90,
        ]);
        $this->assertNotEmpty($createdMaint['id']);

        // Read: obtener mantenimiento por ID y por vehículo
        $fetchedMaint = $maintModel->getById($createdMaint['id']);
        $this->assertEquals('Cambio aceite', $fetchedMaint['type']);
        $listByVehicle = $maintModel->getByVehicleId($veh['id']);
        $this->assertNotEmpty($listByVehicle);

        // Update: modificar costo
        $updatedMaint = $maintModel->update($createdMaint['id'], ['cost' => 120.50]);
        $this->assertEquals('120.50', $updatedMaint['cost']);

        // Delete: eliminar mantenimiento y vehículo
        $this->assertTrue($maintModel->delete($createdMaint['id']));
        $this->assertTrue($vehicleModel->delete($veh['id']));
    }
}

<?php
// PHPUnit bootstrap: prepara la base de datos de pruebas

// 1) Cargar autoload de Composer si existe
$composerAutoload = __DIR__ . '/../vendor/autoload.php';
if (file_exists($composerAutoload)) {
    require_once $composerAutoload;
}

// 2) Cargar clases del proyecto (por si no se usa Composer en este entorno)
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Vehicle.php';
require_once __DIR__ . '/../models/Maintenance.php';

// 3) Variables de entorno para DB de prueba (definidas en phpunit.xml)
$host = getenv('DB_HOST') ?: 'localhost';
$db   = getenv('DB_NAME') ?: 'fleet_maintenance_test';
$user = getenv('DB_USERNAME') ?: 'root';
$pass = getenv('DB_PASSWORD') ?: '';
$dsn  = getenv('DB_DSN') ?: null;

// 4) Crear base de datos de prueba y tablas si no existen
try {
    // Conexión administrativa (sin DB específica) para crear la base si es MySQL
    if (!$dsn) {
        $pdoAdmin = new PDO("mysql:host={$host};charset=utf8mb4", $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]);
        $pdoAdmin->exec("CREATE DATABASE IF NOT EXISTS `{$db}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    }

    // Conexión a la DB de pruebas
    if ($dsn) {
        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]);
    } else {
        $pdo = new PDO("mysql:host={$host};dbname={$db};charset=utf8mb4", $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]);
    }

    // Crear tablas si no existen (sin insertar datos demo)
    $pdo->exec(<<<SQL
        CREATE TABLE IF NOT EXISTS vehicles (
            id INT AUTO_INCREMENT PRIMARY KEY,
            plate VARCHAR(10) NOT NULL UNIQUE,
            brand VARCHAR(50) NOT NULL,
            model VARCHAR(50) NOT NULL,
            year INT NOT NULL,
            mileage INT NOT NULL DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_plate (plate),
            INDEX idx_brand (brand)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    SQL);

    $pdo->exec(<<<SQL
        CREATE TABLE IF NOT EXISTS maintenances (
            id INT AUTO_INCREMENT PRIMARY KEY,
            vehicle_id INT NOT NULL,
            type VARCHAR(100) NOT NULL,
            description TEXT,
            maintenance_date DATE NOT NULL,
            mileage_at_maintenance INT NOT NULL,
            next_maintenance_date DATE,
            next_maintenance_mileage INT,
            cost DECIMAL(10,2) DEFAULT 0.00,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE CASCADE,
            INDEX idx_vehicle_id (vehicle_id),
            INDEX idx_maintenance_date (maintenance_date),
            INDEX idx_next_maintenance_date (next_maintenance_date)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    SQL);

    // Helper global para obtener conexión dentro de tests cuando se requiera
    $GLOBALS['__TEST_DB_PDO__'] = $pdo;
} catch (Throwable $e) {
    fwrite(STDERR, "[bootstrap] Error preparando DB de pruebas: " . $e->getMessage() . PHP_EOL);
    throw $e;
}

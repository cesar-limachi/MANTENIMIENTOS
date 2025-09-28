-- =============================================
-- Sistema de Mantenimiento de Flotas de Vehículos
-- Base de datos MySQL
-- =============================================

CREATE DATABASE IF NOT EXISTS fleet_maintenance;
USE fleet_maintenance;

-- Tabla de vehículos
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

-- Tabla de mantenimientos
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

-- Insertar datos de ejemplo
INSERT INTO vehicles (plate, brand, model, year, mileage) VALUES
('ABC-123', 'Toyota', 'Corolla', 2020, 45000),
('XYZ-789', 'Honda', 'Civic', 2019, 52000),
('DEF-456', 'Ford', 'Focus', 2021, 28000);

INSERT INTO maintenances (vehicle_id, type, description, maintenance_date, mileage_at_maintenance, next_maintenance_date, next_maintenance_mileage, cost) VALUES
(1, 'Cambio de aceite', 'Cambio de aceite y filtro', '2024-01-15', 42000, '2024-07-15', 48000, 45.00),
(1, 'Revisión general', 'Revisión completa del vehículo', '2024-02-01', 43000, '2024-08-01', 49000, 120.00),
(2, 'Cambio de frenos', 'Cambio de pastillas y discos de freno', '2024-01-20', 50000, '2024-07-20', 56000, 180.00),
(3, 'Mantenimiento preventivo', 'Revisión de 30,000 km', '2024-02-10', 28000, '2024-08-10', 34000, 95.00);

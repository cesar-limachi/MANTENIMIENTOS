<?php
/**
 * Modelo para manejo de vehículos
 * Sistema de Mantenimiento de Flotas de Vehículos
 */

require_once 'config/database.php';

class Vehicle {
    private $conn;
    private $table_name = "vehicles";
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    /**
     * Obtiene todos los vehículos
     * @return array Lista de vehículos
     */
    public function getAll() {
        try {
            $query = "SELECT v.*, 
                             COUNT(m.id) as maintenance_count,
                             MAX(m.maintenance_date) as last_maintenance_date
                      FROM " . $this->table_name . " v
                      LEFT JOIN maintenances m ON v.id = m.vehicle_id
                      GROUP BY v.id
                      ORDER BY v.created_at DESC";
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            throw new Exception("Error al obtener vehículos: " . $e->getMessage());
        }
    }
    
    /**
     * Obtiene un vehículo por ID
     * @param int $id ID del vehículo
     * @return array|null Datos del vehículo
     */
    public function getById($id) {
        try {
            $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            
            return $stmt->fetch();
        } catch (PDOException $e) {
            throw new Exception("Error al obtener vehículo: " . $e->getMessage());
        }
    }
    
    /**
     * Obtiene un vehículo por placa
     * @param string $plate Placa del vehículo
     * @return array|null Datos del vehículo
     */
    public function getByPlate($plate) {
        try {
            $query = "SELECT * FROM " . $this->table_name . " WHERE plate = :plate";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':plate', $plate);
            $stmt->execute();
            
            return $stmt->fetch();
        } catch (PDOException $e) {
            throw new Exception("Error al obtener vehículo por placa: " . $e->getMessage());
        }
    }
    
    /**
     * Crea un nuevo vehículo
     * @param array $data Datos del vehículo
     * @return array Datos del vehículo creado
     */
    public function create($data) {
        try {
            // Convertir la placa a mayúsculas para consistencia
            $data['plate'] = strtoupper($data['plate']);

            // Verificar si la placa ya existe
            $existingVehicle = $this->getByPlate($data['plate']);
            if ($existingVehicle) {
                throw new Exception("Ya existe un vehículo con la placa: " . $data['plate'], 409);
            }
            
            $query = "INSERT INTO " . $this->table_name . " 
                      (plate, brand, model, year, mileage) 
                      VALUES (:plate, :brand, :model, :year, :mileage)";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':plate', $data['plate']);
            $stmt->bindParam(':brand', $data['brand']);
            $stmt->bindParam(':model', $data['model']);
            $stmt->bindParam(':year', $data['year']);
            $stmt->bindParam(':mileage', $data['mileage']);
            
            if ($stmt->execute()) {
                $vehicleId = $this->conn->lastInsertId();
                return $this->getById($vehicleId);
            } else {
                throw new Exception("Error al crear vehículo");
            }
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) { // Error de clave duplicada
                throw new Exception("Ya existe un vehículo con la placa: " . $data['plate'], 409);
            }
            throw new Exception("Error al crear vehículo: " . $e->getMessage());
        }
    }
    
    /**
     * Actualiza un vehículo
     * @param int $id ID del vehículo
     * @param array $data Datos a actualizar
     * @return array Datos del vehículo actualizado
     */
    public function update($id, $data) {
        try {
            // Verificar si la placa ya existe en otro vehículo
            if (isset($data['plate'])) {
                $existingVehicle = $this->getByPlate($data['plate']);
                if ($existingVehicle && $existingVehicle['id'] != $id) {
                    throw new Exception("Ya existe un vehículo con la placa: " . $data['plate'], 409);
                }
            }
            
            $fields = [];
            $params = [':id' => $id];
            
            foreach ($data as $key => $value) {
                if (in_array($key, ['plate', 'brand', 'model', 'year', 'mileage'])) {
                    $fields[] = "$key = :$key";
                    $params[":$key"] = $value;
                }
            }
            
            if (empty($fields)) {
                throw new Exception("No hay campos válidos para actualizar");
            }
            
            $query = "UPDATE " . $this->table_name . " SET " . implode(', ', $fields) . " WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            
            if ($stmt->execute($params)) {
                return $this->getById($id);
            } else {
                throw new Exception("Error al actualizar vehículo");
            }
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) { // Error de clave duplicada
                throw new Exception("Ya existe un vehículo con la placa: " . $data['plate'], 409);
            }
            throw new Exception("Error al actualizar vehículo: " . $e->getMessage());
        }
    }
    
    /**
     * Elimina un vehículo
     * @param int $id ID del vehículo
     * @return bool True si se eliminó correctamente
     */
    public function delete($id) {
        try {
            $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            throw new Exception("Error al eliminar vehículo: " . $e->getMessage());
        }
    }
    
    /**
     * Obtiene estadísticas de vehículos
     * @return array Estadísticas
     */
    public function getStats() {
        try {
            $query = "SELECT 
                        COUNT(*) as total_vehicles,
                        AVG(mileage) as avg_mileage,
                        MIN(year) as oldest_year,
                        MAX(year) as newest_year
                      FROM " . $this->table_name;
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            
            return $stmt->fetch();
        } catch (PDOException $e) {
            throw new Exception("Error al obtener estadísticas: " . $e->getMessage());
        }
    }
}
?>

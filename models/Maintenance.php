<?php
/**
 * Modelo para manejo de mantenimientos
 * Sistema de Mantenimiento de Flotas de Vehículos
 */

require_once 'config/database.php';
require_once 'models/Vehicle.php';

class Maintenance {
    private $conn;
    private $table_name = "maintenances";

    // Constantes para la nueva lógica de alertas
    private const MAINT_TYPE_OIL_CHANGE = 'Cambio aceite';
    private const OIL_CHANGE_INTERVAL_KM = 5000;
    private const DEFAULT_MILEAGE_ALERT_THRESHOLD = 1000;
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    /**
     * Obtiene todos los mantenimientos
     * @return array Lista de mantenimientos
     */
    public function getAll() {
        try {
            $query = "SELECT m.*, v.plate, v.brand, v.model 
                      FROM " . $this->table_name . " m
                      JOIN vehicles v ON m.vehicle_id = v.id
                      ORDER BY m.maintenance_date DESC";
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            throw new Exception("Error al obtener mantenimientos: " . $e->getMessage());
        }
    }
    
    /**
     * Obtiene mantenimientos por vehículo
     * @param int $vehicleId ID del vehículo
     * @return array Lista de mantenimientos
     */
    public function getByVehicleId($vehicleId) {
        try {
            $query = "SELECT m.*, v.plate, v.brand, v.model 
                      FROM " . $this->table_name . " m
                      JOIN vehicles v ON m.vehicle_id = v.id
                      WHERE m.vehicle_id = :vehicle_id
                      ORDER BY m.maintenance_date DESC";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':vehicle_id', $vehicleId);
            $stmt->execute();
            
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            throw new Exception("Error al obtener mantenimientos del vehículo: " . $e->getMessage());
        }
    }
    
    /**
     * Obtiene un mantenimiento por ID
     * @param int $id ID del mantenimiento
     * @return array|null Datos del mantenimiento
     */
    public function getById($id) {
        try {
            $query = "SELECT m.*, v.plate, v.brand, v.model 
                      FROM " . $this->table_name . " m
                      JOIN vehicles v ON m.vehicle_id = v.id
                      WHERE m.id = :id";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            
            return $stmt->fetch();
        } catch (PDOException $e) {
            throw new Exception("Error al obtener mantenimiento: " . $e->getMessage());
        }
    }
    
    /**
     * Crea un nuevo mantenimiento
     * @param array $data Datos del mantenimiento
     * @return array Datos del mantenimiento creado
     */
    public function create($data) {
        try {
            // Verificar que el vehículo existe
            $vehicle = new Vehicle();
            $existingVehicle = $vehicle->getById($data['vehicle_id']);
            if (!$existingVehicle) {
                throw new Exception("El vehículo especificado no existe", 404);
            }
            
            $query = "INSERT INTO " . $this->table_name . " 
                      (vehicle_id, type, description, maintenance_date, mileage_at_maintenance, 
                       next_maintenance_date, next_maintenance_mileage, cost) 
                      VALUES (:vehicle_id, :type, :description, :maintenance_date, :mileage_at_maintenance, 
                              :next_maintenance_date, :next_maintenance_mileage, :cost)";
            
            $stmt = $this->conn->prepare($query);
            
            // Preparar variables para bindParam
            $vehicle_id = $data['vehicle_id'];
            $type = $data['type'];
            $description = $data['description'] ?? null;
            $maintenance_date = $data['maintenance_date'];
            $mileage_at_maintenance = $data['mileage_at_maintenance'];
            $next_maintenance_date = $data['next_maintenance_date'] ?? null;
            $next_maintenance_mileage = $data['next_maintenance_mileage'] ?? null;
            $cost = $data['cost'] ?? 0;
            
            $stmt->bindParam(':vehicle_id', $vehicle_id);
            $stmt->bindParam(':type', $type);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':maintenance_date', $maintenance_date);
            $stmt->bindParam(':mileage_at_maintenance', $mileage_at_maintenance);
            $stmt->bindParam(':next_maintenance_date', $next_maintenance_date);
            $stmt->bindParam(':next_maintenance_mileage', $next_maintenance_mileage);
            $stmt->bindParam(':cost', $cost);
            
            if ($stmt->execute()) {
                $maintenanceId = $this->conn->lastInsertId();
                return $this->getById($maintenanceId);
            } else {
                throw new Exception("Error al crear mantenimiento");
            }
        } catch (PDOException $e) {
            throw new Exception("Error al crear mantenimiento: " . $e->getMessage());
        }
    }
    
    /**
     * Actualiza un mantenimiento existente
     * @param int $id ID del mantenimiento
     * @param array $data Datos a actualizar
     * @return array Datos del mantenimiento actualizado
     */
    public function update($id, $data) {
        try {
            $fields = [];
            $params = [':id' => $id];
            
            // Campos permitidos para actualización
            $allowed_fields = ['type', 'description', 'maintenance_date', 'mileage_at_maintenance', 
                               'next_maintenance_date', 'next_maintenance_mileage', 'cost'];
            
            foreach ($data as $key => $value) {
                if (in_array($key, $allowed_fields)) {
                    $fields[] = "$key = :$key";
                    $params[":$key"] = $value;
                }
            }
            
            if (empty($fields)) {
                throw new Exception("No hay campos válidos para actualizar", 400);
            }
            
            $query = "UPDATE " . $this->table_name . " SET " . implode(', ', $fields) . " WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            
            if ($stmt->execute($params)) {
                return $this->getById($id);
            } else {
                throw new Exception("Error al actualizar mantenimiento");
            }
        } catch (PDOException $e) {
            throw new Exception("Error al actualizar mantenimiento: " . $e->getMessage());
        }
    }
    
    /**
     * Elimina un mantenimiento
     * @param int $id ID del mantenimiento
     * @return bool True si se eliminó correctamente
     */
    public function delete($id) {
        try {
            $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            throw new Exception("Error al eliminar mantenimiento: " . $e->getMessage());
        }
    }
    
    /**
     * Obtiene alertas de mantenimiento próximas
     * @param int $daysAhead Días de anticipación para las alertas (default: 30)
     * @return array Lista de alertas
     */
    public function getAlerts($daysAhead = 30) {
        try {
            // Alertas estándar (por fecha y kilometraje futuro)
            $query = "SELECT m.*, v.plate, v.brand, v.model, v.mileage as current_mileage,
                             DATEDIFF(m.next_maintenance_date, CURDATE()) as days_until_maintenance,
                             (m.next_maintenance_mileage - v.mileage) as miles_until_maintenance
                      FROM " . $this->table_name . " m
                      JOIN vehicles v ON m.vehicle_id = v.id
                      WHERE (m.next_maintenance_date IS NOT NULL AND m.next_maintenance_date <= DATE_ADD(CURDATE(), INTERVAL :days_ahead DAY))
                         OR (m.next_maintenance_mileage IS NOT NULL AND m.next_maintenance_mileage <= v.mileage + :mileage_threshold)
                      ORDER BY 
                        CASE 
                          WHEN m.next_maintenance_date IS NOT NULL THEN m.next_maintenance_date
                          ELSE DATE_ADD(CURDATE(), INTERVAL 1 YEAR)
                        END ASC";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':days_ahead', $daysAhead);
            $stmt->bindValue(':mileage_threshold', self::DEFAULT_MILEAGE_ALERT_THRESHOLD, PDO::PARAM_INT);
            $stmt->execute();
            
            $alerts = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            foreach ($alerts as &$alert) {
                $alert['alert_type'] = $this->determineAlertType($alert);
                $alert['priority'] = $this->calculatePriority($alert);
            }

            // Alertas por intervalo (ej. cambio de aceite)
            $intervalAlerts = $this->getOilChangeIntervalAlerts();
            
            // Combinar alertas, evitando duplicados
            $alertIds = array_column($alerts, 'id');
            foreach ($intervalAlerts as $iAlert) {
                if (!in_array($iAlert['id'], $alertIds)) {
                    $alerts[] = $iAlert;
                }
            }
            
            return $alerts;
        } catch (PDOException $e) {
            throw new Exception("Error al obtener alertas: " . $e->getMessage());
        }
    }

    /**
     * Obtiene alertas para mantenimientos recurrentes por intervalo de KM, como cambio de aceite.
     * @return array Lista de alertas de intervalo
     */
    private function getOilChangeIntervalAlerts(): array
    {
        $query = "
            SELECT 
                v.id as vehicle_id, v.plate, v.brand, v.model, v.year, v.mileage as current_mileage,
                last_maint.id, last_maint.type, last_maint.mileage_at_maintenance
            FROM vehicles v
            JOIN (
                -- Subconsulta para encontrar el último mantenimiento de aceite para cada vehículo
                SELECT 
                    m1.vehicle_id, MAX(m1.maintenance_date) as max_date
                FROM maintenances m1
                WHERE m1.type = :maint_type
                GROUP BY m1.vehicle_id
            ) latest ON v.id = latest.vehicle_id
            JOIN maintenances last_maint ON latest.vehicle_id = last_maint.vehicle_id 
                                        AND latest.max_date = last_maint.maintenance_date
            WHERE (v.mileage - last_maint.mileage_at_maintenance) >= ( :interval_km - :threshold_km )
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':maint_type', self::MAINT_TYPE_OIL_CHANGE);
        $stmt->bindValue(':interval_km', self::OIL_CHANGE_INTERVAL_KM, PDO::PARAM_INT);
        $stmt->bindValue(':threshold_km', self::DEFAULT_MILEAGE_ALERT_THRESHOLD, PDO::PARAM_INT);
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $alerts = [];
        foreach ($results as $row) {
            $kmSinceChange = $row['current_mileage'] - $row['mileage_at_maintenance'];
            $milesUntil = self::OIL_CHANGE_INTERVAL_KM - $kmSinceChange;

            $priority = 'low';
            if ($milesUntil <= 200) {
                $priority = 'high';
            } elseif ($milesUntil <= 500) {
                $priority = 'medium';
            }

            $alerts[] = [
                'id' => $row['id'],
                'vehicle_id' => $row['vehicle_id'],
                'plate' => $row['plate'],
                'brand' => $row['brand'],
                'model' => $row['model'],
                'year' => $row['year'],
                'current_mileage' => $row['current_mileage'],
                'type' => self::MAINT_TYPE_OIL_CHANGE,
                'alert_type' => 'mileage_interval',
                'priority' => $priority,
                'days_until_maintenance' => null,
                'miles_until_maintenance' => $milesUntil,
                'next_maintenance_date' => null,
                'next_maintenance_mileage' => null
            ];
        }

        return $alerts;
    }
    
    /**
     * Determina el tipo de alerta
     * @param array $alert Datos de la alerta
     * @return string Tipo de alerta
     */
    private function determineAlertType($alert) {
        $isDateAlert = !empty($alert['next_maintenance_date']) && $alert['days_until_maintenance'] <= 30;
        $isMileageAlert = !empty($alert['next_maintenance_mileage']) && $alert['miles_until_maintenance'] <= self::DEFAULT_MILEAGE_ALERT_THRESHOLD;
        
        if ($isDateAlert && $isMileageAlert) {
            return 'both';
        } elseif ($isDateAlert) {
            return 'date';
        } elseif ($isMileageAlert) {
            return 'mileage';
        }
        
        return 'none'; // No debería ocurrir si la query es correcta
    }
    
    /**
     * Calcula la prioridad de la alerta
     * @param array $alert Datos de la alerta
     * @return string Prioridad (high, medium, low)
     */
    private function calculatePriority($alert) {
        $daysUntil = $alert['days_until_maintenance'] ?? 9999;
        $milesUntil = $alert['miles_until_maintenance'] ?? 9999;
        
        if ($daysUntil <= 7 || $milesUntil <= 200) {
            return 'high';
        } elseif ($daysUntil <= 15 || $milesUntil <= 500) {
            return 'medium';
        } else {
            return 'low';
        }
    }
    
    /**
     * Obtiene estadísticas de mantenimientos
     * @return array Estadísticas
     */
    public function getStats() {
        try {
            $query = "SELECT 
                        COUNT(*) as total_maintenances,
                        AVG(cost) as avg_cost,
                        SUM(cost) as total_cost,
                        COUNT(DISTINCT vehicle_id) as vehicles_with_maintenance
                      FROM " . $this->table_name;
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            
            return $stmt->fetch();
        } catch (PDOException $e) {
            throw new Exception("Error al obtener estadísticas: " . $e->getMessage());
        }
    }
    
    /**
     * Obtiene mantenimientos por mes
     * @param int $year Año (default: año actual)
     * @return array Mantenimientos agrupados por mes
     */
    public function getMonthlyStats($year = null) {
        if (!$year) {
            $year = date('Y');
        }
        
        try {
            $query = "SELECT 
                        MONTH(maintenance_date) as month,
                        COUNT(*) as count,
                        SUM(cost) as total_cost
                      FROM " . $this->table_name . "
                      WHERE YEAR(maintenance_date) = :year
                      GROUP BY MONTH(maintenance_date)
                      ORDER BY month";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':year', $year);
            $stmt->execute();
            
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            throw new Exception("Error al obtener estadísticas mensuales: " . $e->getMessage());
        }
    }
}
?>

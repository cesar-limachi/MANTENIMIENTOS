<?php
/**
 * Modelo para tipos de mantenimiento
 * Sistema de Mantenimiento de Flotas de Vehículos
 */

class MaintenanceType {
    private $db;
    
    public function __construct() {
        // Usar la clase Database directamente; no existe getInstance()
        $database = new Database();
        $this->db = $database->getConnection();
    }
    
    /**
     * Obtiene todos los tipos de mantenimiento únicos de la base de datos
     * @return array Lista de tipos de mantenimiento
     */
    public function getAll() {
        try {
            $query = "SELECT DISTINCT type as name, COUNT(*) as usage_count 
                     FROM maintenances 
                     WHERE type IS NOT NULL AND type != '' 
                     GROUP BY type 
                     ORDER BY usage_count DESC, type ASC";
            
            $stmt = $this->db->prepare($query);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            throw new Exception('Error al obtener tipos de mantenimiento: ' . $e->getMessage());
        }
    }
    
    /**
     * Obtiene tipos de mantenimiento que coincidan con un término de búsqueda
     * @param string $search Término de búsqueda
     * @return array Lista de tipos que coinciden
     */
    public function search($search) {
        try {
            $query = "SELECT DISTINCT type as name, COUNT(*) as usage_count 
                     FROM maintenances 
                     WHERE type IS NOT NULL AND type != '' 
                     AND LOWER(type) LIKE LOWER(?) 
                     GROUP BY type 
                     ORDER BY usage_count DESC, type ASC 
                     LIMIT 10";
            
            $stmt = $this->db->prepare($query);
            $stmt->execute(['%' . $search . '%']);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            throw new Exception('Error al buscar tipos de mantenimiento: ' . $e->getMessage());
        }
    }
    
    /**
     * Verifica si un tipo de mantenimiento existe
     * @param string $type Tipo de mantenimiento
     * @return bool True si existe, false si no
     */
    public function exists($type) {
        try {
            $query = "SELECT COUNT(*) FROM maintenances WHERE LOWER(type) = LOWER(?)";
            $stmt = $this->db->prepare($query);
            $stmt->execute([$type]);
            
            return $stmt->fetchColumn() > 0;
        } catch (PDOException $e) {
            throw new Exception('Error al verificar tipo de mantenimiento: ' . $e->getMessage());
        }
    }
    
    /**
     * Obtiene tipos de mantenimiento predefinidos comunes
     * @return array Lista de tipos predefinidos
     */
    public function getPredefined() {
        return [
            ['name' => 'Cambio de aceite', 'usage_count' => 0],
            ['name' => 'Revisión de frenos', 'usage_count' => 0],
            ['name' => 'Cambio de filtros', 'usage_count' => 0],
            ['name' => 'Revisión general', 'usage_count' => 0],
            ['name' => 'Cambio de llantas', 'usage_count' => 0],
            ['name' => 'Alineación y balanceo', 'usage_count' => 0],
            ['name' => 'Revisión de motor', 'usage_count' => 0],
            ['name' => 'Cambio de batería', 'usage_count' => 0],
            ['name' => 'Revisión de transmisión', 'usage_count' => 0],
            ['name' => 'Mantenimiento preventivo', 'usage_count' => 0]
        ];
    }
    
    /**
     * Obtiene todos los tipos disponibles (de la BD + predefinidos)
     * @return array Lista combinada de tipos
     */
    public function getAllAvailable() {
        try {
            $dbTypes = $this->getAll();
            $predefined = $this->getPredefined();
            
            // Crear array de nombres existentes para evitar duplicados
            $existingNames = array_map('strtolower', array_column($dbTypes, 'name'));
            
            // Agregar tipos predefinidos que no existen en la BD
            foreach ($predefined as $type) {
                if (!in_array(strtolower($type['name']), $existingNames)) {
                    $dbTypes[] = $type;
                }
            }
            
            // Ordenar por uso y luego alfabéticamente
            usort($dbTypes, function($a, $b) {
                if ($a['usage_count'] == $b['usage_count']) {
                    return strcmp($a['name'], $b['name']);
                }
                return $b['usage_count'] - $a['usage_count'];
            });
            
            return $dbTypes;
        } catch (Exception $e) {
            // Si hay error con la BD, devolver solo los predefinidos
            return $this->getPredefined();
        }
    }
}
?>

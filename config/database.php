<?php
/**
 * Configuración de la base de datos
 * Sistema de Mantenimiento de Flotas de Vehículos
 */

class Database {
    private $host = 'localhost';
    private $db_name = 'fleet_maintenance';
    private $username = 'root';
    private $password = '';
    private $conn;

    /**
     * Obtiene la conexión a la base de datos
     * @return PDO|null
     */
    public function getConnection() {
        $this->conn = null;
        
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4",
                $this->username,
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
        } catch(PDOException $exception) {
            throw new Exception("Error de conexión: " . $exception->getMessage());
        }
        
        return $this->conn;
    }
}
?>

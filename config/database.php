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
            // Permitir configuración vía variables de entorno (útil para pruebas)
            $dsn = getenv('DB_DSN') ?: null;
            $host = getenv('DB_HOST') ?: $this->host;
            $db   = getenv('DB_NAME') ?: $this->db_name;
            $user = getenv('DB_USERNAME') ?: $this->username;
            $pass = getenv('DB_PASSWORD') ?: $this->password;

            if ($dsn) {
                $this->conn = new PDO(
                    $dsn,
                    $user,
                    $pass,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false
                    ]
                );
            } else {
                $this->conn = new PDO(
                    "mysql:host=" . $host . ";dbname=" . $db . ";charset=utf8mb4",
                    $user,
                    $pass,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false
                    ]
                );
            }
        } catch(PDOException $exception) {
            throw new Exception("Error de conexión: " . $exception->getMessage());
        }
        
        return $this->conn;
    }
}
?>

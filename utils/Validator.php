<?php
/**
 * Validador de datos para el sistema
 * Sistema de Mantenimiento de Flotas de Vehículos
 */

class Validator {
    
    /**
     * Valida los datos de un vehículo
     * @param array $data Datos del vehículo
     * @throws Exception Si hay errores de validación
     */
    public function validateVehicleData($data) {
        $errors = [];
        
        // Validar campos requeridos
        if (empty($data['plate'])) {
            $errors[] = 'La placa es requerida';
        } else {
            // Limpiar la placa de espacios en blanco
            $plate = trim($data['plate']);
            if (!preg_match('/^[A-Z0-9]{3}-[0-9]{3}$/', $plate)) {
                $errors[] = 'La placa debe tener el formato ABC-123 (3 caracteres alfanuméricos, guión, 3 números)';
            }
        }
        
        if (empty($data['brand'])) {
            $errors[] = 'La marca es requerida';
        } elseif (strlen($data['brand']) < 2) {
            $errors[] = 'La marca debe tener al menos 2 caracteres';
        }
        
        if (empty($data['model'])) {
            $errors[] = 'El modelo es requerido';
        } elseif (strlen($data['model']) < 2) {
            $errors[] = 'El modelo debe tener al menos 2 caracteres';
        }
        
        if (empty($data['year'])) {
            $errors[] = 'El año es requerido';
        } elseif (!is_numeric($data['year']) || $data['year'] < 1900 || $data['year'] > date('Y') + 1) {
            $errors[] = 'El año debe ser un número válido entre 1900 y ' . (date('Y') + 1);
        }
        
        if (!isset($data['mileage']) || !is_numeric($data['mileage']) || $data['mileage'] < 0) {
            $errors[] = 'El kilometraje debe ser un número mayor o igual a 0';
        }
        
        if (!empty($errors)) {
            throw new Exception('Errores de validación: ' . implode(', ', $errors), 422);
        }
    }
    
    /**
     * Valida los datos de un mantenimiento
     * @param array $data Datos del mantenimiento
     * @throws Exception Si hay errores de validación
     */
    public function validateMaintenanceData($data) {
        $errors = [];
        
        // Validar campos requeridos
        if (empty($data['vehicle_id'])) {
            $errors[] = 'El ID del vehículo es requerido';
        } elseif (!is_numeric($data['vehicle_id'])) {
            $errors[] = 'El ID del vehículo debe ser un número';
        }
        
        if (empty($data['type'])) {
            $errors[] = 'El tipo de mantenimiento es requerido';
        } elseif (strlen($data['type']) < 3) {
            $errors[] = 'El tipo de mantenimiento debe tener al menos 3 caracteres';
        }
        
        if (empty($data['maintenance_date'])) {
            $errors[] = 'La fecha de mantenimiento es requerida';
        } elseif (!$this->isValidDate($data['maintenance_date'])) {
            $errors[] = 'La fecha de mantenimiento debe tener el formato YYYY-MM-DD';
        }
        
        if (!isset($data['mileage_at_maintenance']) || !is_numeric($data['mileage_at_maintenance']) || $data['mileage_at_maintenance'] < 0) {
            $errors[] = 'El kilometraje al momento del mantenimiento debe ser un número mayor o igual a 0';
        }
        
        // Validar fechas futuras opcionales
        if (!empty($data['next_maintenance_date']) && !$this->isValidDate($data['next_maintenance_date'])) {
            $errors[] = 'La fecha del próximo mantenimiento debe tener el formato YYYY-MM-DD';
        }
        
        if (!empty($data['next_maintenance_mileage']) && (!is_numeric($data['next_maintenance_mileage']) || $data['next_maintenance_mileage'] < 0)) {
            $errors[] = 'El kilometraje del próximo mantenimiento debe ser un número mayor o igual a 0';
        }
        
        if (!empty($data['cost']) && (!is_numeric($data['cost']) || $data['cost'] < 0)) {
            $errors[] = 'El costo debe ser un número mayor o igual a 0';
        }
        
        if (!empty($errors)) {
            throw new Exception('Errores de validación: ' . implode(', ', $errors), 422);
        }
    }
    
    /**
     * Valida si una fecha tiene el formato correcto
     * @param string $date Fecha a validar
     * @return bool
     */
    private function isValidDate($date) {
        $d = DateTime::createFromFormat('Y-m-d', $date);
        return $d && $d->format('Y-m-d') === $date;
    }
}
?>

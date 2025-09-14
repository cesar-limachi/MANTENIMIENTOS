<?php
/**
 * API RESTful para Sistema de Mantenimiento de Flotas
 * Desarrollado con metodología ágil e integración de IA generativa
 * 
 * Endpoints disponibles:
 * - GET /api.php?path=vehicles
 * - POST /api.php?path=vehicles
 * - POST /api.php?path=maintenances
 * - GET /api.php?path=vehicles/maintenances&vehicle_id=ID
 * - GET /api.php?path=alerts
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Manejar preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once 'config/database.php';
require_once 'models/Vehicle.php';
require_once 'models/Maintenance.php';
require_once 'models/MaintenanceType.php';
require_once 'utils/ResponseHandler.php';
require_once 'utils/Validator.php';

try {
    // Obtener parámetros de la URL
    $path = $_GET['path'] ?? '';
    $method = $_SERVER['REQUEST_METHOD'];
    
    // Inicializar manejador de respuestas
    $responseHandler = new ResponseHandler();
    
    // Validar que el path esté presente
    if (empty($path)) {
        throw new Exception('Parámetro path requerido', 400);
    }
    
    // Enrutamiento de la API
    switch ($path) {
        case 'vehicles':
            handleVehicles($method, $responseHandler);
            break;
            
        case 'maintenances':
            handleMaintenances($method, $responseHandler);
            break;
            
        case 'vehicles/maintenances':
            handleVehicleMaintenances($method, $responseHandler);
            break;
            
        case 'alerts':
            handleAlerts($method, $responseHandler);
            break;
            
        case 'maintenance-types':
            handleMaintenanceTypes($method, $responseHandler);
            break;
        
        case 'vehicle/update':
            handleUpdateVehicle($method, $responseHandler);
            break;

        case 'maintenance/update':
            handleUpdateMaintenance($method, $responseHandler);
            break;

        case 'vehicle/delete':
            handleDeleteVehicle($method, $responseHandler);
            break;

        case 'maintenance/delete':
            handleDeleteMaintenance($method, $responseHandler);
            break;
            
        default:
            throw new Exception('Endpoint no encontrado', 404);
    }
    
} catch (Exception $e) {
    $responseHandler->sendError($e->getMessage(), $e->getCode() ?: 500);
}

/**
 * Maneja las operaciones relacionadas con vehículos
 */
function handleVehicles($method, $responseHandler) {
    $vehicle = new Vehicle();
    
    switch ($method) {
        case 'GET':
            $id = $_GET['id'] ?? null;
            if ($id) {
                $vehicleData = $vehicle->getById($id);
                $responseHandler->sendSuccess('Vehículo obtenido correctamente', $vehicleData);
            } else {
                $vehicles = $vehicle->getAll();
                $responseHandler->sendSuccess('Vehículos obtenidos correctamente', $vehicles);
            }
            break;
            
        case 'POST':
            $json_input = file_get_contents('php://input');
            $data = json_decode($json_input, true);
            
            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new Exception('JSON inválido: ' . json_last_error_msg(), 400);
            }
            
            if (empty($data)) {
                throw new Exception('No se recibieron datos', 400);
            }
            
            $validator = new Validator();
            $validator->validateVehicleData($data);
            
            $result = $vehicle->create($data);
            $responseHandler->sendSuccess('Vehículo registrado correctamente', $result);
            break;
            
        default:
            throw new Exception('Método no permitido', 405);
    }
}

/**
 * Maneja las operaciones relacionadas con mantenimientos
 */
function handleMaintenances($method, $responseHandler) {
    $maintenance = new Maintenance();
    
    switch ($method) {
        case 'GET':
            $id = $_GET['id'] ?? null;
            if ($id) {
                $maintenanceData = $maintenance->getById($id);
                $responseHandler->sendSuccess('Mantenimiento obtenido correctamente', $maintenanceData);
            } else {
                $maintenances = $maintenance->getAll();
                $responseHandler->sendSuccess('Mantenimientos obtenidos correctamente', $maintenances);
            }
            break;

        case 'POST':
            $json_input = file_get_contents('php://input');
            $data = json_decode($json_input, true);
            
            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new Exception('JSON inválido: ' . json_last_error_msg(), 400);
            }
            
            if (empty($data)) {
                throw new Exception('No se recibieron datos', 400);
            }
            
            $validator = new Validator();
            $validator->validateMaintenanceData($data);
            
            $result = $maintenance->create($data);
            $responseHandler->sendSuccess('Mantenimiento registrado correctamente', $result);
            break;
            
        default:
            throw new Exception('Método no permitido', 405);
    }
}

/**
 * Maneja la actualización de un vehículo
 */
function handleUpdateVehicle($method, $responseHandler) {
    if ($method !== 'POST') {
        throw new Exception('Método no permitido', 405);
    }

    $json_input = file_get_contents('php://input');
    $data = json_decode($json_input, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception('JSON inválido: ' . json_last_error_msg(), 400);
    }

    if (empty($data) || !isset($data['id'])) {
        throw new Exception('ID de vehículo y datos son requeridos', 400);
    }

    $vehicle = new Vehicle();
    $result = $vehicle->update($data['id'], $data);
    $responseHandler->sendSuccess('Vehículo actualizado correctamente', $result);
}

/**
 * Maneja la actualización de un mantenimiento
 */
function handleUpdateMaintenance($method, $responseHandler) {
    if ($method !== 'POST') {
        throw new Exception('Método no permitido', 405);
    }

    $json_input = file_get_contents('php://input');
    $data = json_decode($json_input, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception('JSON inválido: ' . json_last_error_msg(), 400);
    }

    if (empty($data) || !isset($data['id'])) {
        throw new Exception('ID de mantenimiento y datos son requeridos', 400);
    }

    $maintenance = new Maintenance();
    $result = $maintenance->update($data['id'], $data);
    $responseHandler->sendSuccess('Mantenimiento actualizado correctamente', $result);
}

/**
 * Maneja la eliminación de un vehículo
 */
function handleDeleteVehicle($method, $responseHandler) {
    if ($method !== 'POST') {
        throw new Exception('Método no permitido', 405);
    }

    $json_input = file_get_contents('php://input');
    $data = json_decode($json_input, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception('JSON inválido: ' . json_last_error_msg(), 400);
    }

    if (empty($data) || !isset($data['id'])) {
        throw new Exception('ID de vehículo requerido', 400);
    }

    $vehicle = new Vehicle();
    $vehicle->delete($data['id']);
    $responseHandler->sendSuccess('Vehículo eliminado correctamente');
}

/**
 * Maneja la eliminación de un mantenimiento
 */
function handleDeleteMaintenance($method, $responseHandler) {
    if ($method !== 'POST') {
        throw new Exception('Método no permitido', 405);
    }

    $json_input = file_get_contents('php://input');
    $data = json_decode($json_input, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception('JSON inválido: ' . json_last_error_msg(), 400);
    }

    if (empty($data) || !isset($data['id'])) {
        throw new Exception('ID de mantenimiento requerido', 400);
    }

    $maintenance = new Maintenance();
    $maintenance->delete($data['id']);
    $responseHandler->sendSuccess('Mantenimiento eliminado correctamente');
}

/**
 * Maneja la obtención de mantenimientos por vehículo
 */
function handleVehicleMaintenances($method, $responseHandler) {
    if ($method !== 'GET') {
        throw new Exception('Método no permitido', 405);
    }
    
    $vehicleId = $_GET['vehicle_id'] ?? null;
    
    if (!$vehicleId) {
        throw new Exception('ID de vehículo requerido', 400);
    }
    
    $maintenance = new Maintenance();
    $maintenances = $maintenance->getByVehicleId($vehicleId);
    
    $responseHandler->sendSuccess('Mantenimientos obtenidos correctamente', $maintenances);
}

/**
 * Maneja las alertas de mantenimiento
 */
function handleAlerts($method, $responseHandler) {
    if ($method !== 'GET') {
        throw new Exception('Método no permitido', 405);
    }
    
    $maintenance = new Maintenance();
    $alerts = $maintenance->getAlerts();
    
    $responseHandler->sendSuccess('Alertas obtenidas correctamente', $alerts);
}

/**
 * Maneja las operaciones relacionadas con tipos de mantenimiento
 */
function handleMaintenanceTypes($method, $responseHandler) {
    if ($method !== 'GET') {
        throw new Exception('Método no permitido', 405);
    }
    
    $maintenanceType = new MaintenanceType();
    $search = $_GET['search'] ?? null;
    
    if ($search) {
        $types = $maintenanceType->search($search);
    } else {
        $types = $maintenanceType->getAllAvailable();
    }
    
    $responseHandler->sendSuccess('Tipos de mantenimiento obtenidos correctamente', $types);
}
?>

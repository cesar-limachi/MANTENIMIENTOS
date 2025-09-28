<?php
/**
 * Manejador de respuestas JSON estandarizadas
 * Sistema de Mantenimiento de Flotas de Vehículos
 */

class ResponseHandler {
    
    /**
     * Envía una respuesta exitosa
     * @param string $message Mensaje de éxito
     * @param mixed $data Datos a retornar
     * @param int $statusCode Código de estado HTTP
     */
    public function sendSuccess($message, $data = null, $statusCode = 200) {
        http_response_code($statusCode);
        
        $response = [
            'success' => true,
            'message' => $message,
            'data' => $data,
            'timestamp' => date('Y-m-d H:i:s')
        ];
        
        echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit();
    }
    
    /**
     * Envía una respuesta de error
     * @param string $message Mensaje de error
     * @param int $statusCode Código de estado HTTP
     * @param mixed $details Detalles adicionales del error
     */
    public function sendError($message, $statusCode = 500, $details = null) {
        http_response_code($statusCode);
        
        $response = [
            'success' => false,
            'message' => $message,
            'error_code' => $statusCode,
            'details' => $details,
            'timestamp' => date('Y-m-d H:i:s')
        ];
        
        echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit();
    }
    
    /**
     * Envía una respuesta de validación
     * @param array $errors Errores de validación
     */
    public function sendValidationError($errors) {
        $this->sendError('Errores de validación', 422, $errors);
    }
}
?>

# Sistema de Mantenimiento de Flotas

Este es un sistema de gestión de mantenimiento de flotas de vehículos, diseñado para registrar, rastrear y administrar mantenimientos de vehículos de manera eficiente.

## Características

*   **Gestión de Vehículos:** Registrar, editar, eliminar y buscar vehículos en la flota.
*   **Historial de Mantenimiento:** Registrar cada mantenimiento realizado a un vehículo, incluyendo detalles como tipo, descripción, costo y kilometraje.
*   **Alertas Proactivas:** El sistema genera alertas para mantenimientos futuros basados en fecha o kilometraje, ayudando a prevenir problemas.
*   **Estadísticas:** Visualización de estadísticas clave sobre la flota, como el número total de vehículos, mantenimientos realizados y costos asociados.

## Tecnología Utilizada

*   **Frontend:** HTML5, CSS3, JavaScript (Vanilla JS)
*   **Backend:** PHP 8
*   **Base de Datos:** MySQL
*   **Servidor:** Apache (generalmente parte de un paquete como XAMPP)

## Instalación y Configuración

1.  **Clonar el Repositorio:**
    ```bash
    git clone <URL-del-repositorio>
    cd MANTENIMIENTO
    ```

2.  **Base de Datos:**
    *   Asegúrate de tener un servidor de MySQL en funcionamiento.
    *   Crea una base de datos llamada `fleet_maintenance`.
    *   Importa el esquema y los datos de ejemplo desde el archivo `database/schema.sql`.

3.  **Configuración del Backend:**
    *   Revisa el archivo `config/database.php` y ajusta las credenciales de conexión a la base de datos si es necesario (por defecto, usuario `root` sin contraseña).

4.  **Ejecutar la Aplicación:**
    *   Coloca la carpeta del proyecto en el directorio `htdocs` de tu servidor Apache (por ejemplo, en XAMPP).
    *   Abre tu navegador y ve a `http://localhost/MANTENIMIENTO/`.

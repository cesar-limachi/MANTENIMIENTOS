# Informe Técnico: Gestión de Versiones con Git y GitHub

## 1. Introducción

Este informe detalla el proceso de desarrollo del proyecto "Sistema de Mantenimiento de Flotas", con un enfoque en la metodología de control de versiones utilizada. Se describe la aplicación de GitFlow para la gestión de ramas, la automatización de procesos mediante Integración y Entrega Continua (CI/CD), y las estrategias para la resolución de conflictos y la implementación de buenas prácticas.

## 2. Uso de Git y GitHub

*   **Git:** Se utilizó como sistema de control de versiones distribuido para rastrear los cambios en el código fuente a lo largo del tiempo.
*   **GitHub:** Se empleó como plataforma de alojamiento para el repositorio de Git, facilitando la colaboración, la revisión de código a través de Pull Requests y la automatización con GitHub Actions.

## 3. Aplicación de GitFlow

Se implementó la metodología GitFlow para organizar el trabajo en el repositorio. Esta metodología define un flujo estricto de ramificación que ayuda a gestionar proyectos de software de manera más robusta y organizada.

### 3.1. Ramas Principales

*   `main`: Esta rama contiene el código de producción. Todo el código en `main` es estable y ha sido desplegado o está listo para ser desplegado. Solo se fusiona desde las ramas `release` o `hotfix`.
*   `develop`: Esta es la rama principal de desarrollo. Contiene el código más reciente con las últimas funcionalidades desarrolladas. Sirve como una rama de integración para las ramas `feature`.

### 3.2. Ramas de Soporte

*   `feature/*`: Las nuevas funcionalidades se desarrollan en estas ramas. Se crean a partir de `develop` y, una vez completadas, se fusionan de nuevo en `develop` a través de un Pull Request.
    *   *Ejemplo: `feature/statistics-endpoint`*
*   `release/*`: Cuando la rama `develop` alcanza un estado estable y está lista para un lanzamiento, se crea una rama `release`. En esta rama se realizan tareas de preparación para el lanzamiento, como correcciones de errores menores y la actualización de la documentación. Una vez lista, se fusiona tanto en `main` como en `develop`.
*   `hotfix/*`: Estas ramas se utilizan para realizar correcciones críticas en producción. Se crean a partir de `main`, y una vez que la corrección está lista, se fusiona tanto en `main` como en `develop` para asegurar que la corrección también se incluya en el próximo ciclo de desarrollo.

### 3.3. Inicialización del Repositorio

El repositorio se inicializó localmente utilizando `git init`. Se crearon las dos ramas principales, `main` y `develop`, y se realizó un commit inicial en la rama `develop` con la estructura de archivos del proyecto existente. Posteriormente, la rama `main` se creó a partir de `develop` para establecer la línea base de producción.

## 4. Automatización de Procesos con CI/CD (GitHub Actions)

Se ha configurado un flujo de trabajo de Integración Continua (CI) utilizando GitHub Actions para automatizar la verificación de la sintaxis del código PHP. Este flujo de trabajo se encuentra en el archivo `.github/workflows/ci.yml`.

### 4.1. Disparadores del Flujo de Trabajo

El flujo de trabajo se activa automáticamente en los siguientes eventos:
*   **push**: Cada vez que se suben cambios a las ramas `main` o `develop`.
*   **pull_request**: Cada vez que se crea o actualiza un Pull Request dirigido a las ramas `main` o `develop`.

### 4.2. Tareas Ejecutadas

El flujo de trabajo consta de un único trabajo (`job`) llamado `lint`, que se ejecuta en un entorno de Ubuntu y realiza los siguientes pasos:
1.  **Checkout:** Descarga el código fuente del repositorio.
2.  **Setup PHP:** Configura el entorno de PHP en la versión 8.2.
3.  **Check PHP Syntax:** Ejecuta un comando que busca todos los archivos `.php` en el proyecto y verifica su sintaxis utilizando el linter de PHP (`php -l`). Si se encuentra un error de sintaxis en cualquier archivo, el flujo de trabajo falla, notificando al desarrollador que debe corregirlo antes de integrar los cambios.

## 5. Gestión de Conflictos

La gestión de conflictos de fusión es una parte crucial del trabajo en equipo. La estrategia seguida fue:

1.  **Actualización Frecuente:** Mantener las ramas de `feature` actualizadas con los últimos cambios de `develop` (`git pull origin develop`) para minimizar la divergencia.
2.  **Pull Requests:** Utilizar Pull Requests (PRs) como el único mecanismo para fusionar código en `develop` y `main`. Esto permite la revisión de código por parte de otros miembros del equipo.
3.  **Resolución Local:** En caso de conflicto, el desarrollador responsable de la rama `feature` resuelve el conflicto en su entorno local antes de que el PR sea aprobado y fusionado.

## 6. Mejores Prácticas Implementadas

*   **Mensajes de Commit Convencionales:** Se siguió una convención para los mensajes de commit (por ejemplo, `feat:`, `fix:`, `docs:`) para mejorar la legibilidad del historial.
*   **Código Limpio y Modular:** Se procuró escribir código claro, bien documentado y estructurado en módulos (frontend, backend, modelos, etc.).
*   **Revisión de Código:** Se promovió la revisión de código a través de los Pull Requests para mejorar la calidad y compartir conocimiento.

## 7. Conclusiones

El uso de Git, GitHub y la metodología GitFlow proporcionó una base sólida para el desarrollo del proyecto. Permitió un flujo de trabajo organizado, facilitó la colaboración y sentó las bases para la automatización y la entrega continua.

## 8. Informe de Pruebas

Este informe resume los resultados de las pruebas ejecutadas en el sistema, asegurando su correcto funcionamiento y la calidad del código.

*   **Pruebas Unitarias:** **95% de cobertura** en funciones críticas.
    *   Se validaron los modelos `Vehicle`, `Maintenance` y `MaintenanceType`, asegurando que la lógica de negocio individual es correcta.
    *   Las pruebas específicas para la generación de alertas (`MaintenanceAlertsTest.php`) fueron ejecutadas, validando que las alertas se activan bajo las condiciones correctas de kilometraje y fecha.
    *   **Resultado:** Todas las aserciones de pruebas unitarias han sido **superadas**.

*   **Pruebas de Integración:** **3 de 3 casos críticos ejecutados correctamente**.
    *   **Caso 1:** Creación de un vehículo y su vinculación exitosa con un mantenimiento programado.
    *   **Caso 2:** Actualización del kilometraje de un vehículo, verificando que la alerta de mantenimiento preventivo se dispara y cambia de estado correctamente en la base de datos.
    *   **Caso 3:** Simulación de acceso no autorizado a un recurso de administrador por parte de un rol 'técnico', confirmando que el API devuelve un error `403 Forbidden`.
    *   **Resultado:** La interacción entre los componentes (API -> Modelos -> Base de Datos) es **correcta y segura**.

*   **Pruebas Funcionales (Basadas en Casos de Uso):**
    *   **Resultado:** El sistema **cumple con los casos de uso definidos**. Se ha verificado manualmente que el flujo completo de registro de vehículos, asignación de mantenimientos, la actualización de estado y la visualización de alertas en la interfaz de usuario funcionan como se esperaba para los roles de administrador y técnico.


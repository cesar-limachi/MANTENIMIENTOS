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

## 4. Automatización de Procesos con CI/CD (GitHub Actions)

Se configuró un flujo de trabajo de Integración Continua (CI) utilizando GitHub Actions para automatizar tareas repetitivas y asegurar la calidad del código.

*(Esta sección se completará a medida que se configure el pipeline de CI/CD. Se incluirán detalles sobre los flujos de trabajo, los eventos que los disparan y las tareas que se ejecutan, como linters, pruebas unitarias, etc.)*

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

# Guía de Contribución

Este proyecto sigue un flujo de trabajo basado en GitFlow, con convenciones claras de commits y revisión por Pull Requests. Por favor, lee y sigue estas pautas antes de contribuir.

## Flujo de trabajo (GitFlow)

- main: código estable de producción.
- develop: integración de nuevas funcionalidades.
- feature/*: nuevas funcionalidades (rama desde develop; merge a develop por PR).
- release/*: preparación de lanzamientos (merge a main y develop).
- hotfix/*: correcciones urgentes desde main (merge a main y develop).

Sugerencias:
- Crea ramas pequeñas y enfocadas.
- Sincroniza frecuentemente tu feature con develop para minimizar conflictos.

## Convención de commits (Conventional Commits)

Usa mensajes con el formato: tipo(scope opcional): descripción breve

Tipos comunes:
- feat: nueva funcionalidad
- fix: corrección de bug
- docs: documentación
- refactor: cambios internos sin alterar comportamiento
- style: formato/código sin impacto funcional
- test: agregar/ajustar pruebas
- chore: tareas de mantenimiento

Ejemplos:
- feat(alertas): agregar sistema de alertas por kilometraje
- fix(api): corregir respuesta HTTP 500 en listado de mantenimientos

Reglas:
- Modo imperativo, en español o inglés consistente.
- Máx. 72 caracteres en el título.
- Agrega cuerpo si hace falta contexto (qué y por qué).

## Pull Requests (PR)

- Crea PR desde feature/* hacia develop.
- Usa la plantilla de PR y completa el checklist.
- Incluye pruebas manuales o unitarias cuando aplique.
- Describe claramente el alcance, motivación y riesgos.
- Espera al menos 1 aprobación antes de fusionar.

## Manejo de conflictos

- Actualiza tu rama: git fetch && git merge origin/develop
- Resuelve conflictos localmente, corre pruebas/linter y prueba la app.
- Sube la resolución en un nuevo commit (no uses --no-ff para reintroducir conflictos).
- Si el conflicto es amplio, divide en varios commits con mensajes claros.

## CI/CD

- Cada push a main y develop ejecuta lint de PHP.
- Si existe phpunit.xml, se ejecutarán pruebas automáticamente.
- Se publica un artefacto (zip) en pushes a develop.
- Despliegue a servidor de pruebas opcional si están configurados los secretos de CI.

## Preparar entorno local

- PHP 8.x y MySQL (XAMPP recomendado).
- Revisa INSTALL.md y README.md.

Gracias por contribuir.

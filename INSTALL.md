# Guía de Instalación - Sistema de Mantenimiento de Flotas

## 🚀 Instalación Rápida

### Requisitos Previos
- **XAMPP** (versión 7.4 o superior)
- **Navegador web** moderno (Chrome, Firefox, Safari, Edge)
- **Conexión a Internet** (para Font Awesome)

### Pasos de Instalación

#### 1. Descargar e Instalar XAMPP
1. Descargar XAMPP desde: https://www.apachefriends.org/
2. Instalar XAMPP en la ubicación por defecto
3. Iniciar XAMPP Control Panel

#### 2. Configurar el Proyecto
1. Copiar la carpeta `MANTENIMIENTO` a `C:\xampp\htdocs\`
2. La estructura debe quedar: `C:\xampp\htdocs\MANTENIMIENTO\`

#### 3. Configurar la Base de Datos
1. Iniciar **Apache** y **MySQL** en XAMPP Control Panel
2. Abrir phpMyAdmin: http://localhost/phpmyadmin
3. Crear nueva base de datos llamada `fleet_maintenance`
4. Importar el archivo `database/schema.sql`
5. Verificar que se crearon las tablas `vehicles` y `maintenances`

#### 4. Verificar la Instalación
1. Abrir navegador en: http://localhost/MANTENIMIENTO/
2. El sistema debe cargar correctamente
3. Verificar que aparecen los vehículos de ejemplo

## 🔧 Configuración Avanzada

### Configuración de Base de Datos
Si necesitas cambiar la configuración de la base de datos, edita el archivo `config/database.php`:

```php
private $host = 'localhost';        // Servidor de base de datos
private $db_name = 'fleet_maintenance';  // Nombre de la base de datos
private $username = 'root';         // Usuario de MySQL
private $password = '';             // Contraseña de MySQL
```

### Configuración de Apache
El archivo `.htaccess` incluye configuraciones para:
- Headers de seguridad
- Compresión de archivos
- Cache de recursos estáticos
- Protección de archivos sensibles

## 🐛 Solución de Problemas

### Error: "No se puede conectar a la base de datos"
**Causa**: MySQL no está ejecutándose o credenciales incorrectas
**Solución**:
1. Verificar que MySQL esté iniciado en XAMPP
2. Comprobar credenciales en `config/database.php`
3. Verificar que la base de datos `fleet_maintenance` existe

### Error: "404 Not Found"
**Causa**: Apache no está ejecutándose o ruta incorrecta
**Solución**:
1. Verificar que Apache esté iniciado en XAMPP
2. Comprobar que el proyecto esté en `C:\xampp\htdocs\MANTENIMIENTO\`
3. Verificar la URL: http://localhost/MANTENIMIENTO/

### Error: "CORS policy"
**Causa**: Problemas de CORS en el navegador
**Solución**:
1. Verificar que el archivo `.htaccess` esté presente
2. Reiniciar Apache en XAMPP
3. Limpiar cache del navegador

### Error: "JavaScript no funciona"
**Causa**: Archivos JS no se cargan correctamente
**Solución**:
1. Verificar que todos los archivos JS estén en `assets/js/`
2. Comprobar la consola del navegador (F12)
3. Verificar que no hay errores de sintaxis

## 📊 Verificación de la Instalación

### Checklist de Verificación
- [ ] XAMPP ejecutándose (Apache + MySQL)
- [ ] Base de datos `fleet_maintenance` creada
- [ ] Tablas `vehicles` y `maintenances` importadas
- [ ] Sistema carga en http://localhost/MANTENIMIENTO/
- [ ] Vehículos de ejemplo visibles
- [ ] Formularios funcionan correctamente
- [ ] Alertas se muestran
- [ ] Estadísticas se calculan

### Datos de Prueba
El sistema incluye datos de ejemplo:
- **3 vehículos** con diferentes marcas y modelos
- **4 mantenimientos** con fechas y costos
- **Alertas activas** para demostración

## 🔒 Consideraciones de Seguridad

### Para Desarrollo Local
- El sistema está configurado para desarrollo local
- Las credenciales por defecto son: usuario `root`, sin contraseña
- Los archivos sensibles están protegidos por `.htaccess`

### Para Producción
- Cambiar credenciales de base de datos
- Configurar HTTPS
- Implementar autenticación de usuarios
- Configurar backup automático

## 📱 Compatibilidad

### Navegadores Soportados
- ✅ Chrome 80+
- ✅ Firefox 75+
- ✅ Safari 13+
- ✅ Edge 80+

### Dispositivos
- ✅ Desktop (1920x1080, 1366x768)
- ✅ Tablet (768x1024)
- ✅ Mobile (375x667, 414x896)

### Sistemas Operativos
- ✅ Windows 10/11
- ✅ macOS 10.15+
- ✅ Linux (Ubuntu 18.04+)

## 🚀 Optimizaciones de Rendimiento

### Configuraciones Recomendadas
1. **PHP**: Habilitar OPcache
2. **MySQL**: Configurar índices apropiados
3. **Apache**: Habilitar mod_deflate y mod_expires
4. **Navegador**: Habilitar cache de recursos

### Monitoreo
- Verificar logs de Apache: `C:\xampp\apache\logs\error.log`
- Verificar logs de MySQL: `C:\xampp\mysql\data\*.err`
- Usar herramientas de desarrollador del navegador

## 📞 Soporte

### Recursos de Ayuda
1. **Documentación**: Revisar `README.md` y `docs/`
2. **Logs**: Verificar logs de Apache y MySQL
3. **Consola**: Revisar consola del navegador (F12)
4. **Comunidad**: Foros de XAMPP y PHP

### Información del Sistema
- **Versión PHP**: 7.4+
- **Versión MySQL**: 5.7+
- **Versión Apache**: 2.4+
- **Arquitectura**: MVC con API RESTful

---

**¡El sistema está listo para usar! Sigue los pasos de instalación y disfruta del Sistema de Mantenimiento de Flotas.**

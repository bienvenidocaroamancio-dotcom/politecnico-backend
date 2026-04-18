# Backend PHP + MySQL - Sistema de Calificaciones

Conversión del backend Flask (Python + SQLite) a PHP + MySQL manteniendo los mismos endpoints y funcionalidad.

## 📋 Requisitos

- PHP 7.4 o superior
- MySQL 5.7 o superior
- Apache con mod_rewrite habilitado
- Extensiones PHP: PDO, pdo_mysql, json, mbstring

## 🚀 Instalación

### 1. Configurar Base de Datos MySQL

```bash
# Acceder a MySQL
mysql -u root -p

# Crear base de datos y ejecutar schema
mysql -u root -p < database/schema.sql
```

### 2. Configurar Conexión

Editar `config/database.php` con tus credenciales de MySQL:

```php
private $host = "localhost";
private $db_name = "calificaciones_db";
private $username = "root";
private $password = "tu_password";
```

### 3. Migrar Datos desde SQLite

```bash
cd database
php migrate_sqlite_to_mysql.php
```

Este script migrará automáticamente todos los datos del backend Flask (SQLite) al nuevo backend PHP (MySQL).

### 4. Configurar Apache

#### Opción A: Virtual Host (Recomendado)

Crear archivo `/etc/apache2/sites-available/calificaciones-api.conf`:

```apache
<VirtualHost *:80>
    ServerName api.calificaciones.local
    DocumentRoot /ruta/a/backend-php/api
    
    <Directory /ruta/a/backend-php/api>
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/calificaciones-api-error.log
    CustomLog ${APACHE_LOG_DIR}/calificaciones-api-access.log combined
</VirtualHost>
```

Habilitar el sitio:
```bash
sudo a2ensite calificaciones-api
sudo systemctl reload apache2
```

Agregar a `/etc/hosts`:
```
127.0.0.1 api.calificaciones.local
```

#### Opción B: Subdirectorio

Copiar `backend-php` a `/var/www/html/`:
```bash
sudo cp -r backend-php /var/www/html/api
```

La API estará disponible en: `http://localhost/api/api/`

### 5. Actualizar Frontend

Cambiar la URL de la API en todos los archivos JavaScript del frontend:

```javascript
// Antes (Flask)
const API_URL = 'http://localhost:5000/api';

// Después (PHP)
const API_URL = 'http://api.calificaciones.local/api';
// o
const API_URL = 'http://localhost/api/api';
```

Archivos a actualizar:
- `calificaciones.js`
- `boletin-form.js`
- `admin-estudiantes.js`
- `ver-boletin-estudiante.js`
- Cualquier otro archivo que haga peticiones a la API

## 📡 Endpoints de la API

Todos los endpoints mantienen la misma estructura que el backend Flask:

### Health Check
```
GET /api/health
```

### Autenticación
```
POST /api/login
Body: {
  "tipo": "estudiante|docente|administrador",
  "codigo": "...",  // para estudiantes
  "usuario": "...", // para docentes/admin
  "password": "..." // para docentes/admin
}
```

### Estudiantes
```
GET    /api/estudiantes                    # Listar todos
GET    /api/estudiantes?grado=4to&seccion=B # Filtrar por grado/sección
GET    /api/estudiantes?cedula=12345678901  # Buscar por cédula
POST   /api/estudiantes                     # Crear estudiante
PUT    /api/estudiantes/{id}                # Actualizar estudiante
DELETE /api/estudiantes/{id}                # Desactivar estudiante
DELETE /api/estudiantes/{id}/desregistrar   # Remover código de acceso
```

### Boletines
```
GET    /api/boletines?cedula=...&año_escolar=... # Obtener boletín
POST   /api/boletines                             # Crear/actualizar boletín
DELETE /api/boletines/{id}                        # Eliminar boletín
```

### Docentes
```
GET    /api/docentes           # Listar docentes
POST   /api/docentes           # Crear docente
PUT    /api/docentes/{id}      # Actualizar docente
DELETE /api/docentes/{id}      # Desactivar docente
```

### Administradores
```
GET    /api/administradores    # Listar administradores
POST   /api/administradores    # Crear administrador
PUT    /api/administradores/{id} # Actualizar administrador
```

## 🔐 Autenticación

El sistema usa tokens Bearer en el header Authorization:

```javascript
fetch('http://api.calificaciones.local/api/estudiantes', {
    headers: {
        'Authorization': 'Bearer ' + token,
        'Content-Type': 'application/json'
    }
})
```

Los tokens expiran después de 24 horas.

## 🗄️ Estructura de Base de Datos

### Tablas Principales

- `estudiantes`: Información de estudiantes
- `docentes`: Información de docentes
- `administradores`: Información de administradores
- `boletines`: Boletines de calificaciones
- `sesiones`: Tokens de autenticación

Ver `database/schema.sql` para el schema completo.

## 🔧 Configuración Avanzada

### Cambiar Tiempo de Expiración de Tokens

Editar `utils/auth.php`:

```php
// Cambiar de 24 horas a 7 días
$expiration = date('Y-m-d H:i:s', strtotime('+7 days'));
```

### Habilitar Logs de Errores

Crear archivo `php.ini` en el directorio raíz:

```ini
error_reporting = E_ALL
display_errors = On
log_errors = On
error_log = /ruta/a/backend-php/logs/php-errors.log
```

## 🧪 Pruebas

### Probar Health Check

```bash
curl http://api.calificaciones.local/api/health
```

Respuesta esperada:
```json
{
  "success": true,
  "mensaje": "Servidor funcionando correctamente",
  "timestamp": "2026-03-17T10:30:00+00:00"
}
```

### Probar Login de Administrador

```bash
curl -X POST http://api.calificaciones.local/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "tipo": "administrador",
    "usuario": "Franklin Santos",
    "password": "Kadame67"
  }'
```

## 🐛 Solución de Problemas

### Error: "No se puede conectar a MySQL"

1. Verificar que MySQL esté ejecutándose:
   ```bash
   sudo systemctl status mysql
   ```

2. Verificar credenciales en `config/database.php`

3. Verificar que la base de datos existe:
   ```bash
   mysql -u root -p -e "SHOW DATABASES;"
   ```

### Error: "404 Not Found"

1. Verificar que mod_rewrite esté habilitado:
   ```bash
   sudo a2enmod rewrite
   sudo systemctl restart apache2
   ```

2. Verificar que `.htaccess` existe en `api/`

3. Verificar que `AllowOverride All` esté configurado en Apache

### Error: "CORS policy"

Verificar que `config/cors.php` esté incluido en `api/index.php`

## 📊 Comparación Flask vs PHP

| Característica | Flask (Antes) | PHP (Ahora) |
|----------------|---------------|-------------|
| Base de Datos | SQLite | MySQL |
| Servidor | Flask dev server | Apache/Nginx |
| Escalabilidad | Limitada | Alta |
| Concurrencia | Baja | Alta |
| Hosting | Render, Heroku | Cualquier hosting PHP |
| Costo | $7-20/mes | $3-10/mes |

## 📝 Notas Importantes

1. **El frontend NO necesita cambios** excepto la URL de la API
2. **Los datos se migran automáticamente** con el script de migración
3. **Los endpoints son idénticos** al backend Flask
4. **El formato JSON es el mismo** que antes
5. **La autenticación funciona igual** con tokens Bearer

## 🆘 Soporte

Si encuentras problemas:

1. Verificar logs de Apache: `/var/log/apache2/error.log`
2. Verificar logs de PHP: Ver configuración en `php.ini`
3. Verificar que todos los archivos tengan permisos correctos:
   ```bash
   sudo chown -R www-data:www-data backend-php
   sudo chmod -R 755 backend-php
   ```

## ✅ Checklist de Migración

- [ ] MySQL instalado y configurado
- [ ] Base de datos creada con schema.sql
- [ ] Datos migrados desde SQLite
- [ ] Apache configurado con mod_rewrite
- [ ] Virtual host o subdirectorio configurado
- [ ] Frontend actualizado con nueva URL de API
- [ ] Pruebas de endpoints realizadas
- [ ] Login de administrador funciona
- [ ] Login de docente funciona
- [ ] Login de estudiante funciona
- [ ] Carga de estudiantes funciona
- [ ] Guardado de boletines funciona

## 🎉 ¡Listo!

Tu backend ahora está ejecutándose en PHP + MySQL con mejor rendimiento y escalabilidad.
